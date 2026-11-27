<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Token sekali pakai, diterbitkan server saat halaman kamera dibuka.
        // Upload tanpa token valid ditolak -> mempersulit upload dari galeri / file lama.
        Schema::create('photo_capture_tokens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('resident_id')->constrained()->cascadeOnDelete();
            $table->string('token', 64)->unique();
            $table->timestamp('expires_at');            // mis. 2 menit
            $table->timestamp('used_at')->nullable();
            $table->timestamps();
        });

        // Gambar (bukti piket, dll). Polymorphic: bisa dipakai tabel lain.
        Schema::create('photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('resident_id')->constrained()->cascadeOnDelete(); // pengunggah
            $table->nullableMorphs('photoable');        // mis. DutySchedule
            $table->foreignId('capture_token_id')->nullable()->unique()
                  ->constrained('photo_capture_tokens')->nullOnDelete(); // token lama boleh dibersihkan tanpa menghapus foto

            $table->string('disk', 30)->default('public');
            $table->string('path');
            $table->string('mime_type', 50);
            $table->unsignedInteger('size_bytes');
            $table->char('sha256', 64)->index();        // deteksi foto yang sama diunggah ulang

            $table->enum('capture_source', ['camera'])->default('camera'); // hanya kamera
            $table->timestamp('captured_at');           // waktu jepret (dari server-side token + client)
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('device_info')->nullable();  // user agent
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('photos');
        Schema::dropIfExists('photo_capture_tokens');
    }
};
