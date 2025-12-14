<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            // 💡 Add your seeder here
            SessionSeeder::class,
            ContestSeeder::class,
            ResourceSeeder::class,
            // Add other seeders (UserSeeder, etc.) here if applicable
        ]);
    }
}
