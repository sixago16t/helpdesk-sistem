<?php

namespace Database\Seeders;

use App\Models\Ticket;
use Illuminate\Database\Seeder;

class TicketSeeder extends Seeder
{
    public function run(): void
    {
        Ticket::insert([

            [
                'ticket_code' => 'TCK-001',
                'title' => 'Printer Tidak Berfungsi',
                'description' => 'Printer kantor tidak bisa mencetak.',
                'user_id' => 3,
                'technician_id' => 2,
                'category_id' => 1,
                'priority_id' => 3,
                'status_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'ticket_code' => 'TCK-002',
                'title' => 'Internet Lambat',
                'description' => 'Kecepatan internet sangat lambat.',
                'user_id' => 3,
                'technician_id' => 2,
                'category_id' => 3,
                'priority_id' => 2,
                'status_id' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'ticket_code' => 'TCK-003',
                'title' => 'Email Tidak Bisa Login',
                'description' => 'Password email selalu gagal.',
                'user_id' => 3,
                'technician_id' => 2,
                'category_id' => 2,
                'priority_id' => 2,
                'status_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'ticket_code' => 'TCK-004',
                'title' => 'Keyboard Rusak',
                'description' => 'Beberapa tombol keyboard mati.',
                'user_id' => 3,
                'technician_id' => 2,
                'category_id' => 1,
                'priority_id' => 1,
                'status_id' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'ticket_code' => 'TCK-005',
                'title' => 'Komputer Blue Screen',
                'description' => 'Komputer tiba-tiba blue screen.',
                'user_id' => 3,
                'technician_id' => 2,
                'category_id' => 1,
                'priority_id' => 3,
                'status_id' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],

        ]);
    }
}