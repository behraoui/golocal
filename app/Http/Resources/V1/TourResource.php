<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TourResource extends JsonResource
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
            'title' => $this->title, // Accessor handles localization
            'location' => $this->location,
            'price' => $this->price,
            'durationHours' => $this->duration_hours,
            'maxParticipants' => $this->max_participants,
            'status' => $this->status,
            'description' => $this->when($this->relationLoaded('guide'), $this->description), // Only show on single view
            'guide' => new GuideResource($this->whenLoaded('guide')),
            'reviews' => ReviewResource::collection($this->whenLoaded('reviews')),
        ];
    }
}
