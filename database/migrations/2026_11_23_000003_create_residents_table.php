<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Penghuni asrama (kolom dari Data_asrama.xlsx + kamar + masa studi)
        Schema::create('residents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->foreignId('room_id')->nullable()->constrained('rooms')->nullOnDelete();

            $table->string('full_name');                // Nama Lengkap
            $table->string('origin_city');              // Asal Daerah/Kota
            $table->string('campus');                   // Asal Kampus
            $table->string('study_program');            // Jurusan/Program Studi
            $table->unsignedSmallInteger('batch_year'); // Angkatan

            $table->date('move_in_date')->nullable();
            $table->date('study_end_date')->nullable(); // masa studi: perkiraan tanggal keluar
            $table->date('move_out_date')->nullable();  // tanggal keluar aktual
            $table->enum('status', ['aktif', 'keluar'])->default('aktif');
            $table->timestamps();

            $table->index(['status', 'study_end_date']);
            $table->index('room_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('residents');
    }
};
