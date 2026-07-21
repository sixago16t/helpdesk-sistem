<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Division;
use App\Models\Priority;
use App\Models\Status;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        
        $itDiv = Division::create(['name' => 'IT Support']);
        $hrdDiv = Division::create(['name' => 'HRD']);

        
        Category::create(['name' => 'Hardware (PC/Printer)']);
        Category::create(['name' => 'Network / Internet']);
        Category::create(['name' => 'Software / Aplikasi']);

        
        Priority::create(['name' => 'Low']);
        Priority::create(['name' => 'Medium']);
        Priority::create(['name' => 'High']);

        
        Status::create(['name' => 'Open']);
        Status::create(['name' => 'On Progress']);
        Status::create(['name' => 'Closed']);

        
        User::create([
            'name' => 'Admin Utama',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'Administrator',
            'division_id' => $itDiv->id,
        ]);

        User::create([
            'name' => 'Teknisi Budi',
            'email' => 'teknisi@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'Teknisi',
            'division_id' => $itDiv->id,
        ]);

        User::create([
            'name' => 'Karyawan Ani',
            'email' => 'karyawan@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'Karyawan',
            'division_id' => $hrdDiv->id,
        ]);
    }
}