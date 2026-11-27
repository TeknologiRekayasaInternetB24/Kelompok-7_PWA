<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/** Contoh master data awal. Sesuaikan dengan kebutuhan asrama. */
class HabitAndDutySeeder extends Seeder
{
    public function run(): void
    {
        // Amalan + target September (dari spreadsheet). Berlaku sampai ada target baru.
        // [nama, tipe, satuan, max, target, periode, label]
        $habits = [
            ["Sholat Jama'ah/di Masjid", 'count', 'kali', 5, 3, 'harian', 'min 3 kali'],
            ['Dzikir Pagi/Petang', 'boolean', null, null, 1, 'harian', 'Ya/Tidak'],
            ['Shalat Tahajud', 'count', 'rakaat', null, 2, 'harian', 'min 2 rakaat'],
            ['Shalat Dhuha', 'count', 'rakaat', null, 2, 'harian', 'min 2 rakaat'],
            ['Tilawah', 'count', 'halaman', null, 4, 'harian', 'min 4 halaman/2 lembar'],
            ['Shaum sunnah', 'count', 'kali', null, 1, 'mingguan', 'min 1 kali sepekan'],
        ];
        foreach ($habits as $i => [$name, $type, $unit, $max, $target, $period, $label]) {
            $id = DB::table('habits')->insertGetId([
                'name' => $name, 'type' => $type, 'unit' => $unit, 'max_value' => $max,
                'sort_order' => $i + 1, 'created_at' => now(), 'updated_at' => now(),
            ]);
            DB::table('habit_targets')->insert([
                'habit_id' => $id, 'effective_from' => '2026-09-01', 'target_value' => $target,
                'target_period' => $period, 'label' => $label,
                'created_at' => now(), 'updated_at' => now(),
            ]);
        }

        $tasks = ['Menyapu & mengepel lantai', 'Membersihkan kamar mandi', 'Membuang sampah',
                  'Merapikan musholla', 'Membersihkan dapur / ruang makan'];
        foreach ($tasks as $name) {
            DB::table('duty_tasks')->insert(['name' => $name,
                'created_at' => now(), 'updated_at' => now()]);
        }
    }
}
