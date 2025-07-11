<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FoodOrderResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'status' => $this->status,
            'totalPrice' => $this->total_price,
            'deliveryAddress' => $this->delivery_address,
            'orderedAt' => $this->created_at->toIso8601String(),
            'restaurant' => new RestaurantResource($this->whenLoaded('restaurant')),
            'items' => $this->order_details, // The 'order_details' column is already a JSON array
        ];
    }
}