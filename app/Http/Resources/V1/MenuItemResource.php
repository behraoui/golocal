<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MenuItemResource extends JsonResource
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
            'description' => $this->description,
            'price' => $this->price,
            'isAvailable' => $this->is_available,
            'image' => $this->image_path ? asset('storage/' . $this->image_path) : null,
        ];
    }
}
