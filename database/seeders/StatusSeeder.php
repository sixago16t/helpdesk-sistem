<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Status;

class StatusSeeder extends Seeder
{
    public function run(): void
    {
        Status::insert([
            ['name' => 'Open'],
            ['name' => 'On Progress'],
            ['name' => 'Closed'],
        ]);
    }
}