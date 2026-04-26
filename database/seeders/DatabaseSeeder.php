<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Database\Seeders\InventorySeeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Sumber Tani 2',
            'email' => 'sumbertani@example.com',
            'password' => Hash::make('sumbertani123'),
            'location' => 'Ciruas, Kab.Serang',
        ]);

        // Panggil InventorySeeder
        $this->call(InventorySeeder::class);
    }
}
