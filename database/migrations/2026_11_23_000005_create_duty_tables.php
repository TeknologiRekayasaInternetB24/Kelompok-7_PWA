<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Master jenis tugas piket
        Schema::create('duty_tasks', function (Blueprint $table) {
            $table->id();
            $table->string('name');                     // mis. Menyapu lantai 1
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Jadwal piket: siapa, tugas apa, tanggal berapa
        Schema::create('duty_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('resident_id')->constrained()->cascadeOnDelete();
            $table->foreignId('duty_task_id')->constrained()->restrictOnDelete();
            $table->date('duty_date');
            $table->enum('status', ['dijadwalkan', 'selesai', 'terlewat'])->default('dijadwalkan');
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->unique(['resident_id', 'duty_task_id', 'duty_date']);
            $table->index('duty_date'); // dashboard: petugas piket hari ini
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('duty_schedules');
        Schema::dropIfExists('duty_tasks');
    }
};
