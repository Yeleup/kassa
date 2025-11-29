<?php

namespace Database\Seeders;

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
            'email' => 'admin@satu-plus.kz',
            'password' => bcrypt('147896'),
        ]);

        User::factory()->create([
            'name' => 'Firestarter',
            'email' => 'catch22@profiversity.com',
            'password' => bcrypt('NJLOED900554'),
        ]);
    }
}
