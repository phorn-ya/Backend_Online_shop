<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CheckoutRequest;
use App\Http\Resources\OrderResource;
use App\Models\Cart;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function store(CheckoutRequest $request)
    {
        $items = Cart::with('product')
            ->where('user_id', $request->user()->id)
            ->get();

        if ($items->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Cart is empty.',
            ], 422);
        }

        $order = DB::transaction(function () use ($request, $items) {
            $order = Order::create([
                'user_id' => $request->user()->id,
                'total_amount' => $items->sum(fn (Cart $item) => $item->quantity * $item->product->price),
                'shipping_address' => $request->shipping_address,
                'status' => 'pending',
            ]);

            foreach ($items as $item) {
                $order->orderItems()->create([
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'price' => $item->product->price,
                ]);
            }

            Cart::where('user_id', $request->user()->id)->delete();

            return $order->load(['orderItems.product', 'user']);
        });

        return (new OrderResource($order))
            ->additional(['message' => 'Order created successfully.']);
    }
}
