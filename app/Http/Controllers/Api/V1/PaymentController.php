<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePaymentRequest;
use App\Http\Resources\PaymentResource;
use App\Models\Commerce\Payment;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request)
    {
        $query = Payment::where('user_id', $request->user()->id)
            ->with('order')
            ->latest();

        $payments = $query->paginate($request->get('per_page', 15));

        return PaymentResource::collection($payments);
    }

    public function store(StorePaymentRequest $request)
    {
        // This would create a payment and initiate YooKassa
        // For now, return a placeholder response
        return response()->json([
            'message' => 'Payment initiated',
            'payment_id' => null,
            'confirmation_url' => null,
        ], 201);
    }

    public function show(Payment $payment)
    {
        $this->authorize('view', $payment);

        return new PaymentResource($payment->load('order'));
    }
}
