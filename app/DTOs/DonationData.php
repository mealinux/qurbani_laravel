<?php

namespace App\DTOs;

class DonationData
{
    public function __construct(
        public string $phone,
        public string $name,
        public int $donation_type_id,
        public int $quantity
    ) {}

    public static function fromRequest($request): self
    {
        return new self(
            phone: $request->input('phone'),
            name: $request->input('name'),
            donation_type_id: $request->input('donation_type_id'),
            quantity: $request->input('quantity'),
        );
    }
}
