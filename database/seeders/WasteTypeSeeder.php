<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\WasteType;
use Illuminate\Database\Seeder;

class WasteTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        WasteType::create([
            'name' => 'Plastik PET',
            'unit' => 'kg',
            'price_per_unit' => 5000,
        ]);
        WasteType::create([
            'name' => 'Kertas HVS',
            'unit' => 'kg',
            'price_per_unit' => 3000,
        ]);
        WasteType::create([
            'name' => 'Logam',
            'unit' => 'kg',
            'price_per_unit' => 10000,
        ]);
    }
}
