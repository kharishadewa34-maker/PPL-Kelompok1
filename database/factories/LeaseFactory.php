<?php

namespace Database\Factories;

use App\Models\Lease;
use App\Models\Room;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Lease> */
class LeaseFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'tenant_id' => Tenant::factory(),
            'room_id' => Room::factory(['monthly_rate' => 750000]),
            'starts_on' => today()->toDateString(),
            'ends_on' => today()->addMonth()->subDay()->toDateString(),
            'monthly_rate' => 750000,
        ];
    }
}
