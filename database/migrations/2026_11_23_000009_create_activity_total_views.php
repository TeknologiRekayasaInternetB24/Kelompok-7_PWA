<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('DROP VIEW IF EXISTS v_weekly_activity_totals');
        DB::statement('DROP VIEW IF EXISTS v_daily_activity_totals');

        // Total HARIAN per penghuni (hanya yang berstatus hadir dihitung sebagai capaian)
        DB::statement("
            CREATE VIEW v_daily_activity_totals AS
            SELECT
                p.resident_id,
                a.activity_date,
                a.week_start,
                COUNT(*)                                                       AS total_kegiatan,
                SUM(CASE WHEN p.status = 'hadir' THEN 1 ELSE 0 END)            AS total_hadir,
                SUM(CASE WHEN p.status = 'izin'  THEN 1 ELSE 0 END)            AS total_izin,
                SUM(CASE WHEN p.status = 'alpa'  THEN 1 ELSE 0 END)            AS total_alpa,
                SUM(CASE WHEN p.status = 'hadir' THEN a.points ELSE 0 END)     AS total_poin,
                SUM(CASE WHEN p.status = 'hadir' THEN a.duration_minutes ELSE 0 END) AS total_menit
            FROM activity_participants p
            JOIN activities a ON a.id = p.activity_id
            GROUP BY p.resident_id, a.activity_date, a.week_start
        ");

        // Total MINGGUAN = akumulasi dari total harian
        DB::statement("
            CREATE VIEW v_weekly_activity_totals AS
            SELECT
                resident_id,
                week_start,
                COUNT(*)            AS hari_berkegiatan,
                SUM(total_kegiatan) AS total_kegiatan,
                SUM(total_hadir)    AS total_hadir,
                SUM(total_izin)     AS total_izin,
                SUM(total_alpa)     AS total_alpa,
                SUM(total_poin)     AS total_poin,
                SUM(total_menit)    AS total_menit
            FROM v_daily_activity_totals
            GROUP BY resident_id, week_start
        ");
    }

    public function down(): void
    {
        DB::statement('DROP VIEW IF EXISTS v_weekly_activity_totals');
        DB::statement('DROP VIEW IF EXISTS v_daily_activity_totals');
    }
};
