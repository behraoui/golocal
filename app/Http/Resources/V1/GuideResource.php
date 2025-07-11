<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GuideResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'name' => $this->name,
            'email' => $this->when(
                $request->user() && $request->user()->tokenCan('read:guide-email'),
                $this->email
            ),
        ];
    }
}
