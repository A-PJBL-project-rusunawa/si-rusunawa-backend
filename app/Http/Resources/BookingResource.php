<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'room_id' => $this->room_id,
            'nim' => $this->nim,
            'phone' => $this->phone,
            'booking_date' => $this->booking_date,
            'check_in_date' => $this->check_in_date,
            'checked_in_at' => $this->checked_in_at,
            'checked_out_at' => $this->checked_out_at,
            'notes' => $this->notes,
            'status' => $this->status,
            'admin_notes' => $this->admin_notes,

            'user' => new UserResource(
                $this->whenLoaded('user')
            ),

            'room' => new RoomResource(
                $this->whenLoaded('room')
            ),

            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
