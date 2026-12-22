<?php

namespace Database\Seeders;

use App\Models\Courier;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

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
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        foreach ([
            ['name' => 'Budi Agung', 'email' => 'budi.agung@example.test', 'phone' => '081234567801', 'level' => 2],
            ['name' => 'Budiono Hadi Agung', 'email' => 'budiono@example.test', 'phone' => '081234567802', 'level' => 3],
            ['name' => 'Siti Rahma', 'email' => 'siti.rahma@example.test', 'phone' => '081234567803', 'level' => 1],
            ['name' => 'Andi Pratama', 'email' => 'andi.pratama@example.test', 'phone' => '081234567804', 'level' => 5],
        ] as $courier) {
            Courier::updateOrCreate(['email' => $courier['email']], $courier + ['is_active' => true]);
        }
    }
}
