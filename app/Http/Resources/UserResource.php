<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'    => $this->id,
            'name'  => $this->name,
            'phone_number' => $this->phone_number,
            'role' => $this->role->name,
            'otp' => $this->otp,
            'otp_expires_at' => $this->otp_expires_at,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at

        ];
    }
}
