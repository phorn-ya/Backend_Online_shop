<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CartRequest;
use App\Http\Resources\CartResource;
use App\Models\Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $items = Cart::with('product.category')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return response()->json([
            'data' => CartResource::collection($items),
            'total' => $items->sum(fn (Cart $item) => $item->quantity * $item->product->price),
        ]);
    }

    public function store(CartRequest $request)
    {
        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $item = Cart::where('user_id', $request->user()->id)
            ->where('product_id', $validated['product_id'])
            ->first();

        if ($item) {
            $item->increment('quantity', $validated['quantity']);
        } else {
            $item = Cart::create([
                'user_id' => $request->user()->id,
                'product_id' => $validated['product_id'],
                'quantity' => $validated['quantity'],
            ]);
        }

        return (new CartResource($item->load('product.category')))
            ->additional(['message' => 'Cart updated successfully.']);
    }

    public function update(CartRequest $request, Cart $cart)
    {
        abort_if($cart->user_id !== $request->user()->id, 403);

        $cart->update([
            'quantity' => $request->integer('quantity'),
        ]);

        return (new CartResource($cart->load('product.category')))
            ->additional(['message' => 'Cart item updated successfully.']);
    }

    public function destroy(Request $request, Cart $cart)
    {
        abort_if($cart->user_id !== $request->user()->id, 403);

        $cart->delete();

        return response()->json([
            'success' => true,
            'message' => 'Cart item removed successfully.',
        ]);
    }
}
