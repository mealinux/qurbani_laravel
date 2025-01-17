<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DonationResource extends JsonResource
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
            'name' => $this->name,
            'donation_type' => $this->donationType->name,
            'quantity' => $this->quantity,
            'phone' => $this->donor->phone,
            'status' => $this->status,
        ];
    }
}
