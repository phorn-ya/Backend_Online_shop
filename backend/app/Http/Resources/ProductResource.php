<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'price' => (float) $this->price,
            'stock' => $this->stock,
            'image' => $this->image,
            'image_url' => $this->image ? (str_starts_with($this->image, 'http') ? $this->image : asset('storage/'.$this->image)) : null,
            'category' => new CategoryResource($this->whenLoaded('category')),
            'reviews' => $this->whenLoaded('reviews', fn () => $this->reviews->map(fn ($review) => [
                'id' => $review->id,
                'rating' => $review->rating,
                'comment' => $review->comment,
                'user' => $review->relationLoaded('user') ? [
                    'id' => $review->user->id,
                    'name' => $review->user->name,
                ] : null,
                'created_at' => $review->created_at,
            ])),
            'created_at' => $this->created_at,
        ];
    }
}
