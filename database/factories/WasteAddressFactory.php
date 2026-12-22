<?php

namespace Database\Factories;

use App\Models\WasteAddress;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<WasteAddress>
 */
class WasteAddressFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'postcode' => '1234AB',
            'house_number' => 5,
            'addition' => null,
        ];
    }
}
