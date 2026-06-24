<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReviewRequest;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Product $product)
    {
        return response()->json([
            'data' => $product->reviews()
                ->with('user:id,name')
                ->latest()
                ->get()
                ->map(fn (Review $review) => [
                    'id' => $review->id,
                    'rating' => $review->rating,
                    'comment' => $review->comment,
                    'user' => $review->user,
                    'created_at' => $review->created_at,
                ]),
        ]);
    }

    public function store(ReviewRequest $request, Product $product)
    {
        $review = Review::updateOrCreate(
            [
                'user_id' => $request->user()->id,
                'product_id' => $product->id,
            ],
            $request->validated()
        );

        return response()->json([
            'message' => $review->wasRecentlyCreated
                ? 'Review created successfully.'
                : 'Review updated successfully.',
            'data' => $review->load('user:id,name'),
        ], $review->wasRecentlyCreated ? 201 : 200);
    }
}
