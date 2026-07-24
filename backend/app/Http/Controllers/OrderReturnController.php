<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderReturn;
use App\Enums\OrderStatus;
use Illuminate\Http\Request;

class OrderReturnController extends Controller
{
    /**
     * Store a newly created order return in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_id' => 'required|exists:orders,id',
            'reason' => 'required|string|max:1000',
        ]);

        $user = $request->user();
        $order = Order::findOrFail($validated['order_id']);

        // Check if the order belongs to the user
        if ($order->user_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized or invalid order.'], 403);
        }

        // Check if the order status is delivered
        if ($order->status !== OrderStatus::Delivered) {
            return response()->json(['message' => 'Returns are only allowed for delivered orders.'], 422);
        }

        // Check if a return already exists for this order
        if (OrderReturn::where('order_id', $order->id)->exists()) {
            return response()->json(['message' => 'A return request has already been submitted for this order.'], 409);
        }

        $orderReturn = OrderReturn::create([
            'user_id' => $user->id,
            'order_id' => $order->id,
            'reason' => $validated['reason'],
            'status' => 'pending',
        ]);

        return response()->json([
            'message' => 'Return request submitted successfully',
            'return' => $orderReturn,
        ], 201);
    }
}
