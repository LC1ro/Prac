<?php

namespace Database\Seeders;

use App\Models\Skate;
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

        $skates = [
            ['model' => 'Bauer Nexus 35', 'size' => '35', 'quantity' => 3],
            ['model' => 'Bauer Nexus 36', 'size' => '36', 'quantity' => 4],
            ['model' => 'Bauer Nexus 37', 'size' => '37', 'quantity' => 5],
            ['model' => 'Bauer Nexus 38', 'size' => '38', 'quantity' => 4],
            ['model' => 'Bauer Nexus 39', 'size' => '39', 'quantity' => 5],
            ['model' => 'Bauer Nexus 40', 'size' => '40', 'quantity' => 6],
            ['model' => 'Bauer Nexus 41', 'size' => '41', 'quantity' => 5],
            ['model' => 'Bauer Nexus 42', 'size' => '42', 'quantity' => 4],
            ['model' => 'Bauer Nexus 43', 'size' => '43', 'quantity' => 3],
            ['model' => 'Bauer Nexus 44', 'size' => '44', 'quantity' => 2],
            ['model' => 'Bauer Nexus 45', 'size' => '45', 'quantity' => 2],
        ];

        foreach ($skates as $skate) {
            Skate::create($skate);
        }
    }
}
