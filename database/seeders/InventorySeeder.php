<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Inventory;

class InventorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            ['product_name' => 'Urea (Subsidi)',       'category' => 'Subsidi',     'price' => 112500, 'unit' => 'Karung (50kg)', 'stock' => 150, 'safe_limit' => 20],
            ['product_name' => 'NPK Phonska (Subsidi)', 'category' => 'Subsidi',     'price' => 115000, 'unit' => 'Karung (50kg)', 'stock' => 85,  'safe_limit' => 20],
            ['product_name' => 'NPK Formula Khusus',   'category' => 'Subsidi',     'price' => 165000, 'unit' => 'Karung (50kg)', 'stock' => 15,  'safe_limit' => 20],
            ['product_name' => 'Pupuk Organik',        'category' => 'Subsidi',     'price' => 32000,  'unit' => 'Karung (40kg)', 'stock' => 40,  'safe_limit' => 15],
            ['product_name' => 'SP-36 (Non-Subsidi)',  'category' => 'Non-Subsidi', 'price' => 210000, 'unit' => 'Karung (50kg)', 'stock' => 5,   'safe_limit' => 10],
        ];

        foreach ($data as $row) {
            Inventory::create($row);
        }
    }
}
