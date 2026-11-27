<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Master daftar amal yaumi / daily habit yang wajib
        Schema::create('habits', function (Blueprint $table) {
            $table->id();
            $table->string('name');                     // mis. Sholat Subuh berjamaah
            $table->string('description')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Isian harian. Ada baris untuk (penghuni, habit, tanggal) = penghuni sudah mengisi hari itu.
        Schema::create('habit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('resident_id')->constrained()->cascadeOnDelete();
            $table->foreignId('habit_id')->constrained()->cascadeOnDelete();
            $table->date('log_date');                   // tanggal yang diisi (bisa backdate, default hari ini)
            $table->boolean('is_done')->default(false);
            $table->string('note')->nullable();
            $table->timestamp('submitted_at')->useCurrent(); // kapan benar-benar diisi
            $table->timestamps();

            $table->unique(['resident_id', 'habit_id', 'log_date']);
            $table->index(['log_date', 'resident_id']); // dashboard: siapa belum isi hari ini
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('habit_logs');
        Schema::dropIfExists('habits');
    }
};
