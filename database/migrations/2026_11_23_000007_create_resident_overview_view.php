<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel/view yang diminta: nama penghuni, no kamar, ketersediaan kamar, masa studi.
        // Ketersediaan dihitung otomatis dari kapasitas - penghuni aktif (tidak perlu diisi manual).
        DB::statement("DROP VIEW IF EXISTS v_resident_overview");
        DB::statement("
            CREATE VIEW v_resident_overview AS
            SELECT
                r.id                AS resident_id,
                r.full_name         AS nama_penghuni,
                rm.room_number      AS no_kamar,
                CASE
                    WHEN rm.id IS NULL THEN NULL
                    WHEN rm.is_under_maintenance = 1 THEN 'perbaikan'
                    WHEN (SELECT COUNT(*) FROM residents x
                          WHERE x.room_id = rm.id AND x.status = 'aktif') >= rm.capacity THEN 'penuh'
                    ELSE 'tersedia'
                END                 AS ketersediaan_kamar,
                r.study_end_date    AS masa_studi_selesai,
                r.status            AS status_penghuni
            FROM residents r
            LEFT JOIN rooms rm ON rm.id = r.room_id
        ");
    }

    public function down(): void
    {
        DB::statement("DROP VIEW IF EXISTS v_resident_overview");
    }
};
