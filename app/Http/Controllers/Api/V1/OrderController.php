<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOrderRequest;
use App\Http\Resources\OrderCollection;
use App\Http\Resources\OrderResource;
use App\Models\Commerce\Order;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request)
    {
        $query = Order::where('user_id', $request->user()->id)
            ->with('items.purchasable', 'payments')
            ->latest();

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->paginate($request->get('per_page', 15));

        return new OrderCollection($orders);
    }

    public function store(StoreOrderRequest $request)
    {
        // This would create an order and calculate totals
        // For now, return a placeholder response
        return response()->json([
            'message' => 'Order created',
            'order_id' => null,
        ], 201);
    }

    public function show(Order $order)
    {
        $this->authorize('view', $order);

        return new OrderResource($order->load('items.purchasable', 'payments'));
    }

    public function cancel(Order $order)
    {
        $this->authorize('cancel', $order);

        if (! in_array($order->status, ['pending', 'processing'])) {
            return response()->json(['message' => 'Order cannot be cancelled'], 400);
        }

        $order->update(['status' => 'cancelled']);

        return new OrderResource($order->load('items.purchasable', 'payments'));
    }
}
