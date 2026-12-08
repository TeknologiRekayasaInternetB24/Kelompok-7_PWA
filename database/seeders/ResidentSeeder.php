<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Data dari Data_asrama.xlsx (20 penghuni).
 * Catatan: file Excel TIDAK memuat no kamar, jadi room_id dibiarkan null.
 * study_end_date adalah ESTIMASI (D3=3 th, D4/S1=4 th, berakhir 31 Agustus) -> koreksi lewat admin.
 */
class ResidentSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['Ahmad Nuur Hasan', 'Nganjuk', 'ITS', 'S1-Teknik Elektro', 2024],
            ['Muhammad Habib Al Banna', 'Bukittinggi', 'ITS', 'S1-Teknik Fisika', 2024],
            ['Aldy Rahman Maulana', 'Bangkalan', 'PENS', 'D4-Sistem Pembangkit Energi', 2024],
            ['Fadhil Muhammad Daffa', 'Magetan', 'PENS', 'D4-Teknik Informatika', 2024],
            ["Muhammad 'Abid Muhtarom", 'Samarinda', 'PENS', 'D4-Teknologi Rekayasa Internet', 2024],
            ['Fajar Maulana Yusuf', 'Bekasi', 'PPNS', 'D3-Tenik Permesinan Kapal', 2024],
            ['Muhibbuddin', 'Gresik', 'PPNS', 'D4-Manajemen Bisnis', 2024],
            ['Irfan Muhtarum', 'Surabaya', 'UNAIR', 'S1-Kedokteran', 2024],
            ['Muhammad Azzam Al Mubarok', 'Palembang', 'ITS', 'S1-Matematika', 2025],
            ['Raden Ahmad Fawwaz', 'Denpasar', 'ITS', 'S1-Sains Aktuaria', 2025],
            ['Abiyyu Iqbal Rawi', 'Tulungagung', 'ITS', 'D4-Teknologi Rekayasa Otomasi', 2025],
            ['Muhammad Nadhif Chasbullah', 'Gresik', 'ITS', 'D4-Teknologi Rekayasa Manufaktur', 2025],
            ['Qois Salam Syauqi', 'Sukoharjo', 'ITS', 'S1-Teknik Elektro', 2025],
            ['Ismail Saleh', 'Mandailing Natal, Sumatera Utara', 'UNAIR', 'S1-Kimia', 2025],
            ['Muhammad Azmiy Ulwan', 'Kediri', 'ITS', 'S1-Matematika', 2025],
            ['Satria Raihan Bagaskara', 'Kediri', 'ITS', 'D4-Teknologi Rekayasa Konstruksi Bangunan Air', 2025],
            ['Rifky Baihaqi Muhammad Amin', 'Jepara', 'PPNS', 'D4-Manajemen Bisnis', 2025],
            ['Umair Muhammad Tamam', 'Yogyakarta', 'PENS', 'D3-Teknik Informatika', 2025],
            ['Muhammad Roby Darmawan', 'Gresik', 'PENS', 'Teknik Elektro Industri', 2024],
            ['M. Ariq Ridho', 'Pasuruan', 'PPNS', 'Teknik Perancangan dan Konstruksi Kapal', 2025],
        ];

        DB::transaction(function () use ($rows) {
            foreach ($rows as [$name, $city, $campus, $program, $batch]) {
                $base = Str::slug($name, '.');
                $username = $base;
                $i = 2;
                while (User::where('username', $username)->exists()) {
                    $username = $base . $i++;
                }

                $user = User::create([
                    'name'     => $name,
                    'username' => $username,
                    'password' => Hash::make('ganti-password-ini'), // WAJIB diganti saat login pertama
                    'role'     => 'penghuni',
                ]);

                $years = str_starts_with($program, 'D3') ? 3 : 4;

                DB::table('residents')->insert([
                    'user_id'        => $user->id,
                    'full_name'      => $name,
                    'origin_city'    => $city,
                    'campus'         => $campus,
                    'study_program'  => $program,
                    'batch_year'     => $batch,
                    'move_in_date'   => "$batch-08-01",
                    'study_end_date' => ($batch + $years) . '-08-31',
                    'status'         => 'aktif',
                    'created_at'     => now(),
                    'updated_at'     => now(),
                ]);
            }
        });
    }
}
