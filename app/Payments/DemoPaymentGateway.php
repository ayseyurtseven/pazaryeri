<?php

namespace App\Payments;

use Illuminate\Support\Str;

/** Eğitim amaçlı sağlayıcı: para çekmez, başarılı ve başarısız ödemeyi canlandırır. */
class DemoPaymentGateway implements DirectPaymentGateway
{
    public function name(): string
    {
        return 'demo';
    }

    public function refund(string $paymentId, int $amount): void
    {
        // Demo: iade edilecek gerçek para yok.
    }

    public function charge(int $amount, string $reference, array $payload = []): PaymentResult
    {
        $successful = ($payload['demo_card'] ?? 'success') !== 'fail';

        return new PaymentResult(
            successful: $successful,
            transactionId: 'DEMO-'.Str::upper(Str::random(12)),
            message: $successful ? 'Demo ödeme onaylandı.' : 'Banka ödemeyi reddetti (demo: yetersiz bakiye).',
            raw: ['reference' => $reference, 'amount' => $amount, 'demo' => true],
        );
    }
}
