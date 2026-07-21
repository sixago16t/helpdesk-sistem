<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_code')->unique(); // Contoh: TCK-20240101-001
            $table->string('title');
            $table->text('description');

            // User Pembuat Tiket (Karyawan)
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->onDelete('cascade');

            // Teknisi yang Menangani (Bisa NULL jika belum ditugaskan Admin)
            $table->foreignId('technician_id')
                  ->nullable()
                  ->constrained('users')
                  ->onDelete('set null');

            // Master Data Foreign Keys
            $table->foreignId('category_id')
                  ->constrained('categories')
                  ->onDelete('cascade');

            $table->foreignId('priority_id')
                  ->constrained('priorities')
                  ->onDelete('cascade');

            $table->foreignId('status_id')
                  ->constrained('statuses')
                  ->onDelete('cascade');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};