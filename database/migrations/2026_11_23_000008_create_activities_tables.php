<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Kegiatan harian. HANYA admin/pengurus yang membuat & mengisi (dibatasi lewat Policy).
        Schema::create('activities', function (Blueprint $table) {
            $table->id();
            $table->string('title');                          // mis. Kajian ba'da Maghrib, Olahraga pagi
            $table->text('description')->nullable();
            $table->date('activity_date');
            $table->date('week_start');                       // Senin pada pekan tsb (diisi otomatis oleh Model)
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->unsignedSmallInteger('duration_minutes')->default(0);
            $table->unsignedSmallInteger('points')->default(1); // bobot kegiatan untuk akumulasi
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();

            $table->index('activity_date');
            $table->index('week_start');
        });

        // Keikutsertaan penghuni pada sebuah kegiatan (dicatat admin).
        Schema::create('activity_participants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('activity_id')->constrained()->cascadeOnDelete();
            $table->foreignId('resident_id')->constrained()->cascadeOnDelete();
            $table->enum('status', ['terjadwal', 'hadir', 'izin', 'alpa'])->default('terjadwal');
            $table->string('note')->nullable();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['activity_id', 'resident_id']);
            $table->index(['resident_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_participants');
        Schema::dropIfExists('activities');
    }
};
