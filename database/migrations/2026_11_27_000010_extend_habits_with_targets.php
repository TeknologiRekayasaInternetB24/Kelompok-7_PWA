<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Master amalan: jenis isian & satuan
        Schema::table('habits', function (Blueprint $table) {
            $table->enum('type', ['boolean', 'count'])->default('boolean')->after('description'); // Ya/Tidak atau angka
            $table->string('unit', 20)->nullable()->after('type');                // kali, rakaat, halaman
            $table->decimal('max_value', 6, 2)->nullable()->after('unit');        // batas atas (mis. jama'ah = 5), untuk persentase
        });

        // Target per amalan, bisa berubah tiap bulan (kolom "Bulan" + "Target" di spreadsheet)
        Schema::create('habit_targets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('habit_id')->constrained()->cascadeOnDelete();
            $table->date('effective_from');                                        // tgl 1 bulan mulai berlaku
            $table->decimal('target_value', 6, 2);                                 // min 3 / min 2 / 1 (ya)
            $table->enum('target_period', ['harian', 'mingguan'])->default('harian'); // Shaum: min 1 kali sepekan
            $table->string('label')->nullable();                                   // teks tampilan: "min 4 halaman/2 lembar"
            $table->timestamps();

            $table->unique(['habit_id', 'effective_from']);
        });

        // Pengumpulan: tiap isian menyimpan JUMLAH dan menunjuk target yang berlaku saat itu
        Schema::table('habit_logs', function (Blueprint $table) {
            $table->decimal('value', 6, 2)->default(0)->after('log_date');        // boolean: 1/0, count: angka
            $table->foreignId('habit_target_id')->nullable()->after('value')
                  ->constrained('habit_targets')->nullOnDelete();
            $table->date('week_start')->nullable()->after('habit_target_id');     // Senin (diisi Model)
            $table->date('month_start')->nullable()->after('week_start');         // tgl 1 (diisi Model)

            $table->index(['resident_id', 'week_start']);
            $table->index(['resident_id', 'month_start']);
        });
    }

    public function down(): void
    {
        Schema::table('habit_logs', function (Blueprint $table) {
            $table->dropIndex(['resident_id', 'week_start']);
            $table->dropIndex(['resident_id', 'month_start']);
            $table->dropConstrainedForeignId('habit_target_id');
            $table->dropColumn(['value', 'week_start', 'month_start']);
        });
        Schema::dropIfExists('habit_targets');
        Schema::table('habits', function (Blueprint $table) {
            $table->dropColumn(['type', 'unit', 'max_value']);
        });
    }
};
