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
            CategorySeeder::class,
            DivisionSeeder::class,
            PrioritySeeder::class,
            StatusSeeder::class,
            UserSeeder::class,
            TicketSeeder::class,
        ]);
    }
}