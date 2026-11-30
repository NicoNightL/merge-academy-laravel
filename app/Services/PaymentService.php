<?php

namespace App\Services;

use App\Models\Commerce\Order;
use App\Models\Commerce\Payment;
use App\Models\Commerce\PromoCode;
use App\Models\Commerce\Refund;
use Illuminate\Support\Str;
use YooKassa\Client;
use YooKassa\Model\Payment as YooKassaPayment;
use YooKassa\Request\Payments\CancelPaymentRequest;
use YooKassa\Request\Payments\CapturePaymentRequest;
use YooKassa\Request\Payments\CreatePaymentRequest;
use YooKassa\Request\Refunds\CreateRefundRequest;

class PaymentService
{
    protected Client $client;

    public function __construct()
    {
        $this->client = new Client;
        $this->client->setAuth(
            config('yookassa.shop_id'),
            config('yookassa.secret_key')
        );
    }

    public function createPayment(Order $order, string $paymentMethod = 'bank_card', ?string $returnUrl = null): Payment
    {
        $payment = Payment::create([
            'order_id' => $order->id,
            'user_id' => $order->user_id,
            'status' => 'pending',
            'amount' => $order->total,
            'currency' => $order->currency,
            'payment_method' => $paymentMethod,
            'description' => "Order #{$order->number}",
            'metadata' => [
                'order_number' => $order->number,
            ],
        ]);

        // Create YooKassa payment
        $yooKassaPayment = $this->createYooKassaPayment($payment, $returnUrl);

        $payment->update([
            'yookassa_id' => $yooKassaPayment->getId(),
            'confirmation_url' => $yooKassaPayment->getConfirmation()->getConfirmationUrl() ?? null,
            'expires_at' => now()->addHours(24),
        ]);

        return $payment->fresh();
    }

    protected function createYooKassaPayment(Payment $payment, ?string $returnUrl): YooKassaPayment
    {
        $request = new CreatePaymentRequest;
        $request->setAmount([
            'value' => number_format($payment->amount / 100, 2, '.', ''),
            'currency' => $payment->currency,
        ]);
        $request->setCapture(true);
        $request->setDescription($payment->description);
        $request->setMetadata($payment->metadata);
        $request->setPaymentMethodData([
            'type' => $payment->payment_method,
        ]);

        if ($returnUrl) {
            $request->setConfirmation([
                'type' => 'redirect',
                'return_url' => $returnUrl,
            ]);
        }

        return $this->client->createPayment($request, Str::uuid()->toString());
    }

    public function capturePayment(Payment $payment): Payment
    {
        if ($payment->status !== 'waiting_for_capture') {
            throw new \Exception('Payment cannot be captured');
        }

        $request = new CapturePaymentRequest;
        $request->setAmount([
            'value' => number_format($payment->amount / 100, 2, '.', ''),
            'currency' => $payment->currency,
        ]);

        $yooKassaPayment = $this->client->capturePayment($payment->yookassa_id, $request);

        $payment->update([
            'status' => $this->mapYooKassaStatus($yooKassaPayment->getStatus()),
            'paid_at' => $yooKassaPayment->getPaidAt() ? Carbon::parse($yooKassaPayment->getPaidAt()) : now(),
        ]);

        // Update order status
        $payment->order->update(['status' => 'paid']);

        return $payment->fresh();
    }

    public function cancelPayment(Payment $payment): Payment
    {
        if (! in_array($payment->status, ['pending', 'waiting_for_capture'])) {
            throw new \Exception('Payment cannot be cancelled');
        }

        $request = new CancelPaymentRequest;
        $yooKassaPayment = $this->client->cancelPayment($payment->yookassa_id, $request);

        $payment->update([
            'status' => $this->mapYooKassaStatus($yooKassaPayment->getStatus()),
        ]);

        $payment->order->update(['status' => 'cancelled']);

        return $payment->fresh();
    }

    public function refundPayment(Payment $payment, int $amount, string $reason): Refund
    {
        if ($payment->status !== 'succeeded') {
            throw new \Exception('Only succeeded payments can be refunded');
        }

        if ($payment->refunded_amount + $amount > $payment->amount) {
            throw new \Exception('Refund amount exceeds payment amount');
        }

        $request = new CreateRefundRequest;
        $request->setAmount([
            'value' => number_format($amount / 100, 2, '.', ''),
            'currency' => $payment->currency,
        ]);
        $request->setPaymentId($payment->yookassa_id);
        $request->setDescription($reason);

        $yooKassaRefund = $this->client->createRefund($request, Str::uuid()->toString());

        $refund = Refund::create([
            'payment_id' => $payment->id,
            'order_id' => $payment->order_id,
            'yookassa_refund_id' => $yooKassaRefund->getId(),
            'amount' => $amount,
            'currency' => $payment->currency,
            'reason' => $reason,
            'status' => $this->mapYooKassaRefundStatus($yooKassaRefund->getStatus()),
            'refunded_at' => $yooKassaRefund->getRefundedAt() ? Carbon::parse($yooKassaRefund->getRefundedAt()) : now(),
        ]);

        $payment->increment('refunded_amount', $amount);

        if ($payment->refunded_amount >= $payment->amount) {
            $payment->update(['status' => 'refunded']);
        } elseif ($payment->refunded_amount > 0) {
            $payment->update(['status' => 'partially_refunded']);
        }

        return $refund;
    }

    public function handleWebhook(array $data): void
    {
        $event = $data['event'] ?? null;
        $object = $data['object'] ?? null;

        if (! $event || ! $object) {
            return;
        }

        $payment = Payment::where('yookassa_id', $object['id'])->first();

        if (! $payment) {
            return;
        }

        match ($event) {
            'payment.succeeded' => $this->handlePaymentSucceeded($payment, $object),
            'payment.waiting_for_capture' => $this->handlePaymentWaitingForCapture($payment, $object),
            'payment.canceled' => $this->handlePaymentCanceled($payment, $object),
            'refund.succeeded' => $this->handleRefundSucceeded($payment, $object),
            default => null,
        };
    }

    protected function handlePaymentSucceeded(Payment $payment, array $object): void
    {
        $payment->update([
            'status' => 'succeeded',
            'paid_at' => isset($object['paid_at']) ? Carbon::parse($object['paid_at']) : now(),
            'payment_method' => $object['payment_method']['type'] ?? $payment->payment_method,
        ]);

        $payment->order->update(['status' => 'paid']);
    }

    protected function handlePaymentWaitingForCapture(Payment $payment, array $object): void
    {
        $payment->update(['status' => 'waiting_for_capture']);
        $payment->order->update(['status' => 'processing']);
    }

    protected function handlePaymentCanceled(Payment $payment, array $object): void
    {
        $payment->update(['status' => 'canceled']);
        $payment->order->update(['status' => 'cancelled']);
    }

    protected function handleRefundSucceeded(Payment $payment, array $object): void
    {
        $refund = Refund::where('yookassa_refund_id', $object['id'])->first();

        if ($refund) {
            $refund->update([
                'status' => 'succeeded',
                'refunded_at' => isset($object['refunded_at']) ? Carbon::parse($object['refunded_at']) : now(),
            ]);
        }

        $payment->increment('refunded_amount', $object['amount']['value'] * 100);

        if ($payment->refunded_amount >= $payment->amount) {
            $payment->update(['status' => 'refunded']);
        } elseif ($payment->refunded_amount > 0) {
            $payment->update(['status' => 'partially_refunded']);
        }
    }

    protected function mapYooKassaStatus(string $status): string
    {
        return match ($status) {
            'pending' => 'pending',
            'waiting_for_capture' => 'waiting_for_capture',
            'succeeded' => 'succeeded',
            'canceled' => 'canceled',
            default => 'pending',
        };
    }

    protected function mapYooKassaRefundStatus(string $status): string
    {
        return match ($status) {
            'pending' => 'pending',
            'succeeded' => 'succeeded',
            default => 'pending',
        };
    }

    public function applyPromoCode(Order $order, PromoCode $promoCode): void
    {
        $discount = $this->calculateDiscount($order->subtotal, $promoCode);

        $order->update([
            'promo_code_id' => $promoCode->id,
            'discount' => $discount,
            'total' => $order->subtotal - $discount + $order->tax,
        ]);

        $promoCode->increment('used_count');
    }

    protected function calculateDiscount(int $subtotal, PromoCode $promoCode): int
    {
        if ($promoCode->type === 'percentage') {
            $discount = floor($subtotal * $promoCode->value / 100);
            if ($promoCode->max_discount_amount > 0) {
                $discount = min($discount, $promoCode->max_discount_amount);
            }

            return $discount;
        }

        // fixed_amount
        return min($promoCode->value, $subtotal);
    }
}
