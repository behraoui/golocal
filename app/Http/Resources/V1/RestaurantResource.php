<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RestaurantResource extends JsonResource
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
            'name' => $this->name, // Accessor handles localization
            'address' => $this->address,
            'isOpen' => $this->is_open,
            'mainImage' => $this->main_image_path ? asset('storage/' . $this->main_image_path) : null,
            'description' => $this->when($request->route()->getName() === 'api.v1.restaurants.show', $this->description), // Only show full description on detail view
            'menu' => MenuItemResource::collection($this->whenLoaded('menuItems')),
        ];
    }
}
