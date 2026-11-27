<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['v_habit_weekly_progress', 'v_habit_weekly_totals', 'v_habit_daily_progress'] as $v) {
            DB::statement("DROP VIEW IF EXISTS $v");
        }

        // HARIAN: tiap isian dibandingkan dengan target yang berlaku
        DB::statement("
            CREATE VIEW v_habit_daily_progress AS
            SELECT
                l.id AS log_id, l.resident_id, l.habit_id, h.name AS habit_name, h.type, h.unit,
                l.log_date, l.week_start, l.month_start, l.value,
                t.target_value, t.target_period, t.label AS target_label,
                CASE WHEN l.value >= t.target_value THEN 1 ELSE 0 END AS is_met,
                CASE
                    WHEN t.target_period <> 'harian' THEN NULL
                    WHEN l.value >= COALESCE(h.max_value, t.target_value) THEN 100.0
                    ELSE l.value * 100.0 / COALESCE(h.max_value, t.target_value)
                END AS daily_percent
            FROM habit_logs l
            JOIN habits h ON h.id = l.habit_id
            JOIN habit_targets t ON t.id = l.habit_target_id
        ");

        // Akumulasi MINGGUAN dari data harian
        DB::statement("
            CREATE VIEW v_habit_weekly_totals AS
            SELECT
                resident_id, habit_id, habit_name, week_start,
                MAX(target_period) AS target_period,
                MAX(target_value)  AS target_value,
                COUNT(*)           AS days_logged,
                SUM(is_met)        AS days_met,
                SUM(value)         AS total_value
            FROM v_habit_daily_progress
            GROUP BY resident_id, habit_id, habit_name, week_start
        ");

        // Hasil mingguan: target harian -> hari terpenuhi / 7 ; target mingguan -> total / target
        DB::statement("
            CREATE VIEW v_habit_weekly_progress AS
            SELECT
                w.*,
                CASE
                    WHEN target_period = 'mingguan' THEN
                        CASE WHEN total_value >= target_value THEN 1 ELSE 0 END
                    ELSE CASE WHEN days_met >= 7 THEN 1 ELSE 0 END
                END AS is_week_met,
                CASE
                    WHEN target_period = 'mingguan' THEN
                        CASE WHEN total_value >= target_value THEN 100.0 ELSE total_value * 100.0 / target_value END
                    ELSE days_met * 100.0 / 7
                END AS weekly_percent
            FROM v_habit_weekly_totals w
        ");
    }

    public function down(): void
    {
        foreach (['v_habit_weekly_progress', 'v_habit_weekly_totals', 'v_habit_daily_progress'] as $v) {
            DB::statement("DROP VIEW IF EXISTS $v");
        }
    }
};
