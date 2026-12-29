<?php

namespace App\Payments;

use App\Exceptions\PaymentFailedException;
use App\Models\Order;
use App\Support\Money;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

/** iyzico Checkout Form. İmza yöntemi iyzipay-php istemcisindeki IYZWSv2 ile aynıdır. */
class IyzicoPaymentGateway implements HostedPaymentGateway
{
    private const string INITIALIZE = '/payment/iyzipos/checkoutform/initialize/auth/ecom';

    private const string RETRIEVE = '/payment/iyzipos/checkoutform/auth/ecom/detail/';

    private const string REFUND = '/v2/payment/refund';

    public function __construct(
        private readonly string $apiKey,
        private readonly string $secretKey,
        private readonly string $baseUrl,
    ) {}

    public function name(): string
    {
        return 'iyzico';
    }

    public function start(Order $order, string $callbackUrl, string $ip): HostedPayment
    {
        $order->loadMissing('user', 'subOrders.items.variant.product.category');
        $items = $this->basketItems($order);
        $address = $order->address;
        $contact = [
            'contactName' => $address['full_name'] ?? $order->user->name,
            'city' => $address['city'] ?? '',
            'country' => 'Turkey',
            'address' => trim(($address['full_address'] ?? '').' '.($address['district'] ?? '')),
        ];
        $fullName = Str::squish($contact['contactName']);

        $response = $this->post(self::INITIALIZE, [
            'locale' => 'tr',
            'conversationId' => $order->order_number,
            // price: sepet toplamı, paidPrice: kupon düşülmüş, gerçekten çekilecek tutar.
            'price' => $this->price(Money::toKurus($order->subtotal) + Money::toKurus($order->shipping)),
            'basketId' => $order->order_number,
            'paymentGroup' => 'PRODUCT',
            'buyer' => [
                'id' => (string) $order->user->id,
                'name' => Str::contains($fullName, ' ') ? Str::beforeLast($fullName, ' ') : $fullName,
                'surname' => Str::afterLast($fullName, ' '),
                // Kimlik numarası toplanmıyor; sandbox bu örnek değeri kabul eder.
                'identityNumber' => '11111111111',
                'email' => $order->user->email,
                'gsmNumber' => $this->phone($address['phone'] ?? ''),
                'registrationAddress' => $contact['address'],
                'city' => $contact['city'],
                'country' => 'Turkey',
                'ip' => $ip,
            ],
            'shippingAddress' => $contact,
            'billingAddress' => $contact,
            'basketItems' => $items,
            'callbackUrl' => $callbackUrl,
            'currency' => 'TRY',
            'paidPrice' => $this->price(Money::toKurus($order->total)),
            'forceThreeDS' => 1,
            'enabledInstallments' => [1],
        ]);

        if (($response['status'] ?? null) !== 'success' || empty($response['token']) || empty($response['paymentPageUrl'])) {
            throw new PaymentFailedException('iyzico ödeme sayfası açılamadı: '.($response['errorMessage'] ?? 'bilinmeyen hata'));
        }

        return new HostedPayment($response['token'], $response['paymentPageUrl']);
    }

    public function verify(string $token): PaymentResult
    {
        $response = $this->post(self::RETRIEVE, ['locale' => 'tr', 'token' => $token]);

        // fraudStatus 1: onaylı, 0: incelemede, -1: reddedildi.
        $successful = ($response['status'] ?? null) === 'success'
            && ($response['paymentStatus'] ?? null) === 'SUCCESS'
            && (int) ($response['fraudStatus'] ?? 0) === 1
            && ($response['currency'] ?? null) === 'TRY';

        return new PaymentResult(
            successful: $successful,
            transactionId: (string) ($response['paymentId'] ?? ''),
            message: $successful ? 'Ödeme onaylandı.' : ($response['errorMessage'] ?? 'Ödeme tamamlanmadı.'),
            raw: array_intersect_key($response, array_flip([
                'status', 'paymentStatus', 'paymentId', 'fraudStatus', 'mdStatus', 'price', 'paidPrice', 'currency',
                'basketId', 'installment', 'cardAssociation', 'cardFamily', 'lastFourDigits', 'errorCode', 'errorMessage',
            ])),
            amount: Money::toKurus($response['paidPrice'] ?? 0),
            reference: isset($response['basketId']) ? (string) $response['basketId'] : null,
        );
    }

    public function refund(string $paymentId, int $amount): void
    {
        $response = $this->post(self::REFUND, [
            'locale' => 'tr',
            'paymentId' => $paymentId,
            'price' => $this->price($amount),
            'ip' => request()->ip() ?? '127.0.0.1',
        ]);

        if (($response['status'] ?? null) !== 'success') {
            throw new PaymentFailedException('iyzico iadesi yapılamadı: '.($response['errorMessage'] ?? 'bilinmeyen hata'));
        }
    }

    /** @return list<array<string, string>> Kalemlerin toplamı "price" alanına eşit olmak zorundadır. */
    private function basketItems(Order $order): array
    {
        $items = [];
        foreach ($order->subOrders as $subOrder) {
            foreach ($subOrder->items as $item) {
                $items[] = [
                    'id' => 'U'.$item->id,
                    'name' => Str::limit($item->product_name, 100, ''),
                    'category1' => $item->variant?->product?->category->name ?? 'Genel',
                    'itemType' => 'PHYSICAL',
                    'price' => $this->price(Money::toKurus($item->price) * $item->quantity),
                ];
            }
            if (Money::toKurus($subOrder->shipping) > 0) {
                $items[] = [
                    'id' => 'K'.$subOrder->id, 'name' => 'Kargo', 'category1' => 'Kargo', 'itemType' => 'VIRTUAL',
                    'price' => $this->price(Money::toKurus($subOrder->shipping)),
                ];
            }
        }

        return $items;
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function post(string $path, array $data): array
    {
        // İmza, gönderilen metnin birebir aynısı üzerinden hesaplanır.
        $body = json_encode($data, JSON_THROW_ON_ERROR);
        $random = Str::random(16);
        $signature = hash_hmac('sha256', $random.$path.$body, $this->secretKey);
        $authorization = base64_encode("apiKey:{$this->apiKey}&randomKey:{$random}&signature:{$signature}");

        try {
            return Http::withHeaders(['Authorization' => 'IYZWSv2 '.$authorization, 'Accept' => 'application/json'])
                ->timeout(20)
                ->withBody($body, 'application/json')
                ->post($this->baseUrl.$path)
                ->json() ?? [];
        } catch (ConnectionException $exception) {
            throw new PaymentUnavailableException('iyzico\'ya şu anda ulaşılamıyor. Lütfen biraz sonra tekrar dene.', previous: $exception);
        }
    }

    private function price(int $kurus): string
    {
        return Money::toDecimal($kurus);
    }

    private function phone(string $phone): string
    {
        $digits = (string) preg_replace('/\D/', '', $phone);

        return '+90'.substr($digits, -10);
    }
}
