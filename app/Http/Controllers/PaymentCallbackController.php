<?php

namespace App\Http\Controllers;

use App\Actions\Orders\FinishHostedPaymentAction;
use App\Enums\PaymentStatus;
use App\Models\Payment;
use App\Payments\HostedPaymentGateway;
use App\Payments\PaymentGateway;
use App\Payments\PaymentUnavailableException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * iyzico, müşterinin tarayıcısını buraya POST ile geri gönderir. İstek başka siteden geldiği için
 * oturum çerezi taşımaz; bu yüzden rota oturum ve CSRF katmanlarının dışındadır.
 */
class PaymentCallbackController extends Controller
{
    public function __invoke(Request $request, PaymentGateway $gateway, FinishHostedPaymentAction $finish): RedirectResponse
    {
        abort_unless($gateway instanceof HostedPaymentGateway, 404);
        $token = $request->input('token');
        abort_unless(is_string($token) && $token !== '', 404);

        $payment = Payment::query()->where('provider', $gateway->name())->where('transaction_id', $token)->firstOrFail();

        try {
            $order = $finish->execute($payment, $gateway);
        } catch (PaymentUnavailableException) {
            $order = $payment->order; // Sonuç henüz bilinmiyor; sipariş "ödeme bekliyor" kalır.
        }

        return $order->payment_status === PaymentStatus::Failed
            ? redirect()->to(route('checkout.failed'), 303)
            : redirect()->to(route('orders.show', $order), 303);
    }
}
