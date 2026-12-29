<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RoomResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'room_number' => $this->room_number,
            'building' => $this->building,
            'type' => $this->type,
            'capacity' => $this->capacity,
            'price' => $this->price,
            'description' => $this->description,
            'status' => $this->status,
            'facilities' => RoomFacilityResource::collection(
                $this->whenLoaded('facilities')
            ),
        ];
    }
}
