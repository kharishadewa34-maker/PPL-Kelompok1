<?php

namespace Database\Seeders;

use App\Models\Facility;
use Illuminate\Database\Seeder;

class FacilitySeeder extends Seeder
{
    public function run(): void
    {
        Facility::firstOrCreate(['name' => 'Dapur bersama'], ['description' => 'Dapur yang dapat digunakan penghuni kos.']);
        Facility::firstOrCreate(['name' => 'Area parkir'], ['description' => 'Area parkir kendaraan penghuni kos.']);
    }
}
