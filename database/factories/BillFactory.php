<?php

namespace Database\Factories;

use App\Models\Bill;
use App\Models\Lease;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Bill> */
class BillFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'lease_id' => Lease::factory(),
            'period' => today()->startOfMonth()->toDateString(),
            'amount' => 750000,
            'status' => 'belum_lunas',
        ];
    }
}
