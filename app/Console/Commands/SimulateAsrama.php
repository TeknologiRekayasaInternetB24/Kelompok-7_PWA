<?php

namespace App\Console\Commands;

use App\Models\{Activity, ActivityParticipant, DutySchedule, DutyTask, Habit, HabitLog,
    HabitTarget, HabitWeeklyProgress, Photo, PhotoCaptureToken, Resident, Room, User};
use Illuminate\Console\Command;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Throwable;

/**
 * Simulasi pengujian database asrama.
 *   php artisan asrama:simulate          -> semua data uji DIBATALKAN (rollback) setelah selesai
 *   php artisan asrama:simulate --keep   -> data uji DISIMPAN (nama berawalan "SIM") agar dashboard terisi
 */
class SimulateAsrama extends Command
{
    protected $signature = 'asrama:simulate {--keep : Simpan data simulasi (bawaan: rollback)}';
    protected $description = 'Simulasi pengujian tabel, view, relasi, dan aturan database asrama';

    private array $rows = [];

    private function check(string $name, callable $fn, string $hint = ''): void
    {
        try {
            $ok  = (bool) $fn();
            $msg = $ok ? '' : $hint;
        } catch (Throwable $e) {
            $ok  = false;
            $msg = class_basename($e) . ': ' . mb_substr($e->getMessage(), 0, 140);
        }
        $this->rows[] = [$ok ? 'PASS' : 'FAIL', $name, $msg];
    }

    /** True bila operasi ditolak database (pelanggaran unique/enum/FK). Dijalankan dalam savepoint. */
    private function rejected(callable $fn): bool
    {
        try {
            DB::transaction($fn);
            return false;
        } catch (QueryException) {
            return true;
        }
    }

    private function near($a, float $b): bool
    {
        return abs((float) $a - $b) < 0.01;
    }

    public function handle(): int
    {
        DB::beginTransaction();
        try {
            $this->runAll();
        } finally {
            $this->option('keep') ? DB::commit() : DB::rollBack();
        }

        $this->table(['Hasil', 'Pengujian', 'Keterangan'], $this->rows);
        $fail = count(array_filter($this->rows, fn ($r) => $r[0] === 'FAIL'));
        $this->newLine();
        $fail === 0
            ? $this->info('SEMUA ' . count($this->rows) . ' PENGUJIAN LULUS.')
            : $this->error("$fail dari " . count($this->rows) . ' pengujian GAGAL.');
        $this->line($this->option('keep')
            ? 'Data simulasi DISIMPAN (cari nama berawalan "SIM").'
            : 'Data simulasi dibatalkan (rollback); database Anda tidak berubah.');

        return $fail === 0 ? self::SUCCESS : self::FAILURE;
    }

    private function runAll(): void
    {
        $tag = Str::lower(Str::random(5));

        // ---- 1. Struktur: tabel & view
        $objects = ['users', 'rooms', 'residents', 'habits', 'habit_targets', 'habit_logs', 'duty_tasks',
            'duty_schedules', 'photo_capture_tokens', 'photos', 'activities', 'activity_participants',
            'v_resident_overview', 'v_daily_activity_totals', 'v_weekly_activity_totals',
            'v_habit_daily_progress', 'v_habit_weekly_totals', 'v_habit_weekly_progress'];
        foreach ($objects as $t) {
            $this->check("[Struktur] $t bisa dibaca", fn () => is_object(DB::table($t)->limit(1)->get()),
                'Jalankan php artisan migrate');
        }

        // ---- 2. Data awal dari seeder
        $this->check('[Seeder] Penghuni ada', fn () => Resident::count() >= 1, 'Jalankan php artisan db:seed');
        $this->check('[Seeder] 6 amalan + target', fn () => Habit::count() >= 6 && HabitTarget::count() >= 6, 'Jalankan db:seed');
        $this->check('[Seeder] Tugas piket ada', fn () => DutyTask::count() >= 1, 'Jalankan db:seed');
        $this->check('[Seeder] Akun admin ada', fn () => User::where('role', 'admin')->exists(), 'Jalankan db:seed');

        // ---- Data uji terisolasi
        $mkUser = fn (string $n, string $role = 'penghuni') => User::create([
            'name' => "SIM $n", 'username' => "sim_{$n}_$tag", 'password' => 'rahasia123', 'role' => $role]);
        $mkRes = fn (User $u, string $n) => Resident::create([
            'user_id' => $u->id, 'full_name' => "SIM Penghuni $n", 'origin_city' => 'Surabaya', 'campus' => 'ITS',
            'study_program' => 'S1-Uji', 'batch_year' => 2025, 'study_end_date' => '2029-08-31', 'status' => 'aktif']);

        $admin = $mkUser('admin', 'admin');
        $ua = $mkUser('a');
        $ub = $mkUser('b');
        $a = $mkRes($ua, 'A');
        $b = $mkRes($ub, 'B');

        // ---- 3. Kamar & ketersediaan
        $room = Room::create(['room_number' => "SIM-$tag", 'capacity' => 1]);
        $a->update(['room_id' => $room->id]);
        $ov = fn () => DB::table('v_resident_overview')->where('resident_id', $a->id)->first();
        $this->check('[Kamar] kapasitas 1 + 1 penghuni => penuh, no kamar tampil',
            fn () => $ov()->ketersediaan_kamar === 'penuh' && $ov()->no_kamar === $room->room_number);
        $room->update(['capacity' => 2]);
        $this->check('[Kamar] kapasitas 2 => tersedia', fn () => $ov()->ketersediaan_kamar === 'tersedia');
        $this->check('[Kamar] Model Room->availability = tersedia', fn () => $room->fresh()->availability === 'tersedia');
        $room->update(['is_under_maintenance' => true]);
        $this->check('[Kamar] perbaikan => ketersediaan perbaikan', fn () => $ov()->ketersediaan_kamar === 'perbaikan');
        $this->check('[Kamar] penghuni tanpa kamar => ketersediaan kosong',
            fn () => DB::table('v_resident_overview')->where('resident_id', $b->id)->first()->ketersediaan_kamar === null);
        $this->check('[Kamar] masa studi tampil di view',
            fn () => str_starts_with((string) $ov()->masa_studi_selesai, '2029-08-31'));
        $this->check('[Kamar] no kamar tidak boleh kembar',
            fn () => $this->rejected(fn () => Room::create(['room_number' => $room->room_number])));

        // ---- 4. Daily habit & target
        $jam = Habit::where('name', 'like', '%Jama%')->first();
        $dzk = Habit::where('name', 'like', '%Dzikir%')->first();
        $shm = Habit::where('name', 'like', '%Shaum%')->first();
        $log = fn (Resident $r, Habit $h, string $d, float $v) => HabitLog::updateOrCreate(
            ['resident_id' => $r->id, 'habit_id' => $h->id, 'log_date' => $d], ['value' => $v]);

        $l1 = null;
        $this->check('[Habit] isian otomatis menunjuk target + pekan + bulan', function () use (&$l1, $log, $a, $jam) {
            $l1 = $log($a, $jam, '2026-09-14', 4);
            return $l1->habit_target_id !== null
                && $l1->week_start->toDateString() === '2026-09-14'
                && $l1->month_start->toDateString() === '2026-09-01';
        });
        $this->check('[Habit] nilai 4 (target min 3) => is_done true', fn () => $l1->fresh()->is_done === true);
        $this->check('[Habit] nilai 2 (target min 3) => is_done false', fn () => $log($a, $jam, '2026-09-15', 2)->fresh()->is_done === false);
        foreach (['2026-09-16', '2026-09-17', '2026-09-18', '2026-09-19', '2026-09-20'] as $d) {
            $log($a, $jam, $d, 5);
        }
        $this->check('[Habit] isian ganda (penghuni+amalan+tanggal sama) ditolak',
            fn () => $this->rejected(fn () => HabitLog::create(
                ['resident_id' => $a->id, 'habit_id' => $jam->id, 'log_date' => '2026-09-14', 'value' => 1])));

        $daily = fn (string $d, Habit $h) => DB::table('v_habit_daily_progress')
            ->where('resident_id', $a->id)->where('habit_id', $h->id)->where('log_date', $d)->first();
        $this->check('[Harian] jama\'ah 4 => terpenuhi, 80%',
            fn () => (int) $daily('2026-09-14', $jam)->is_met === 1 && $this->near($daily('2026-09-14', $jam)->daily_percent, 80));
        $this->check('[Harian] jama\'ah 2 => belum terpenuhi, 40%',
            fn () => (int) $daily('2026-09-15', $jam)->is_met === 0 && $this->near($daily('2026-09-15', $jam)->daily_percent, 40));
        $log($a, $dzk, '2026-09-14', 1);
        $this->check('[Harian] dzikir Ya (tanpa max) => 100%', fn () => $this->near($daily('2026-09-14', $dzk)->daily_percent, 100));

        $week = fn (Habit $h) => DB::table('v_habit_weekly_progress')
            ->where('resident_id', $a->id)->where('habit_id', $h->id)->where('week_start', '2026-09-14')->first();
        $this->check('[Mingguan] jama\'ah 6 dari 7 hari terpenuhi, total 31, 85,7%, belum penuh', function () use ($week, $jam) {
            $w = $week($jam);
            return (int) $w->days_met === 6 && $this->near($w->total_value, 31)
                && $this->near($w->weekly_percent, 85.714) && (int) $w->is_week_met === 0;
        });
        $log($a, $jam, '2026-09-15', 3); // perbaiki hari ke-2 menjadi 3 (memenuhi)
        $this->check('[Mingguan] setelah koreksi: 7/7 hari, total 32, 100%, pekan terpenuhi', function () use ($week, $jam) {
            $w = $week($jam);
            return (int) $w->days_met === 7 && $this->near($w->total_value, 32)
                && $this->near($w->weekly_percent, 100) && (int) $w->is_week_met === 1;
        });
        $log($a, $shm, '2026-09-17', 1);
        $this->check('[Mingguan] shaum target mingguan: 1 kali => terpenuhi 100%', function () use ($week, $shm) {
            $w = $week($shm);
            return $w->target_period === 'mingguan' && (int) $w->is_week_met === 1 && $this->near($w->weekly_percent, 100);
        });
        $this->check('[Mingguan] model HabitWeeklyProgress terbaca + punya key', function () use ($a, $jam) {
            $m = HabitWeeklyProgress::where('resident_id', $a->id)->where('habit_id', $jam->id)->first();
            return $m && str_contains((string) $m->getKey(), (string) $a->id);
        });

        $newT = HabitTarget::create(['habit_id' => $jam->id, 'effective_from' => '2027-01-01', 'target_value' => 4, 'target_period' => 'harian']);
        $this->check('[Target] target baru (min 4) berlaku mulai tanggalnya; sebelum itu pakai target lama', function () use ($log, $a, $jam, $newT) {
            $old = $log($a, $jam, '2026-12-31', 3);
            $new = $log($a, $jam, '2027-01-05', 3);
            return $old->habit_target_id !== $newT->id && $new->habit_target_id === $newT->id
                && $new->fresh()->is_done === false;
        });

        // ---- 5. Dashboard: belum isi habit hari ini
        $log($a, $dzk, today()->toDateString(), 1);
        $belum = Resident::active()->whereDoesntHave('habitLogs', fn ($q) => $q->whereDate('log_date', today()))->pluck('id');
        $this->check('[Dashboard] penghuni sudah isi tidak ada di daftar "belum isi"', fn () => !$belum->contains($a->id));
        $this->check('[Dashboard] penghuni belum isi ada di daftar "belum isi"', fn () => $belum->contains($b->id));

        // ---- 6. Piket + foto
        $task = DutyTask::first();
        $sch = null;
        $this->check('[Piket] jadwal piket dibuat, status awal dijadwalkan', function () use (&$sch, $a, $task) {
            $sch = DutySchedule::create(['resident_id' => $a->id, 'duty_task_id' => $task->id, 'duty_date' => today()->toDateString()]);
            return $sch->fresh()->status === 'dijadwalkan';
        });
        $this->check('[Piket] jadwal ganda (penghuni+tugas+tanggal) ditolak',
            fn () => $this->rejected(fn () => DutySchedule::create(
                ['resident_id' => $a->id, 'duty_task_id' => $task->id, 'duty_date' => today()->toDateString()])));
        $this->check('[Piket] petugas hari ini terbaca beserta tugasnya',
            fn () => DutySchedule::with('task')->whereDate('duty_date', today())->where('resident_id', $a->id)->first()?->task?->id === $task->id);

        $mkToken = fn () => PhotoCaptureToken::create(['resident_id' => $a->id, 'token' => Str::random(64), 'expires_at' => now()->addMinutes(2)]);
        $tok = $mkToken();
        $photoData = fn ($t, string $src = 'camera') => [
            'resident_id' => $a->id, 'photoable_type' => $sch->getMorphClass(), 'photoable_id' => $sch->id,
            'capture_token_id' => $t->id, 'path' => 'sim/test.jpg', 'mime_type' => 'image/jpeg', 'size_bytes' => 1000,
            'sha256' => hash('sha256', Str::random(10)), 'capture_source' => $src, 'captured_at' => now()];
        $this->check('[Foto] bukti foto tersimpan & terhubung ke jadwal piket', function () use ($photoData, $tok, $sch) {
            Photo::create($photoData($tok));
            return $sch->photos()->count() === 1;
        });
        $this->check('[Foto] token kamera hanya sekali pakai', fn () => $this->rejected(fn () => Photo::create($photoData($tok))));
        $this->check('[Foto] sumber selain kamera (galeri) ditolak',
            fn () => $this->rejected(fn () => Photo::create($photoData($mkToken(), 'gallery'))));
        $this->check('[Foto] amal yaumi tidak punya relasi foto', fn () => !method_exists(HabitLog::class, 'photos'));
        $sch->update(['status' => 'selesai', 'completed_at' => now()]);
        $this->check('[Piket] status selesai terbaca di hitungan dashboard',
            fn () => DutySchedule::whereDate('duty_date', today())->where('status', 'selesai')->where('resident_id', $a->id)->count() === 1);

        // ---- 7. Kegiatan harian -> mingguan
        $act = fn (string $t, string $d, int $pts, int $min) => Activity::create([
            'title' => "SIM $t", 'activity_date' => $d, 'duration_minutes' => $min, 'points' => $pts, 'created_by' => $admin->id]);
        $a1 = $act('Kajian', '2026-09-14', 2, 60);
        $a2 = $act('Olahraga', '2026-09-14', 1, 30);
        $a3 = $act('Gotong royong', '2026-09-15', 1, 45);
        $a4 = $act('Seminar', '2026-09-16', 5, 90);
        $part = fn (Activity $x, string $st) => ActivityParticipant::create(
            ['activity_id' => $x->id, 'resident_id' => $a->id, 'status' => $st, 'recorded_by' => $admin->id]);
        $part($a1, 'hadir'); $part($a2, 'izin'); $part($a3, 'hadir');
        $p4 = $part($a4, 'terjadwal');
        $this->check('[Kegiatan] week_start otomatis = Senin pekan itu',
            fn () => $a1->fresh()->week_start->toDateString() === '2026-09-14' && $a3->fresh()->week_start->toDateString() === '2026-09-14');
        $this->check('[Kegiatan] peserta ganda ditolak', fn () => $this->rejected(fn () => $part($a1, 'hadir')));
        $this->check('[Kegiatan] total HARIAN 14 Sep: 2 kegiatan, 1 hadir, 1 izin, 2 poin, 60 menit', function () use ($a) {
            $d = DB::table('v_daily_activity_totals')->where('resident_id', $a->id)->where('activity_date', '2026-09-14')->first();
            return (int) $d->total_kegiatan === 2 && (int) $d->total_hadir === 1 && (int) $d->total_izin === 1
                && (int) $d->total_poin === 2 && (int) $d->total_menit === 60;
        });
        $this->check('[Kegiatan] status "terjadwal" tidak dihitung poin/menit', function () use ($a) {
            $d = DB::table('v_daily_activity_totals')->where('resident_id', $a->id)->where('activity_date', '2026-09-16')->first();
            return (int) $d->total_kegiatan === 1 && (int) $d->total_hadir === 0 && (int) $d->total_poin === 0 && (int) $d->total_menit === 0;
        });
        $this->check('[Kegiatan] total MINGGUAN = akumulasi harian (3 hari, 4 kegiatan, 2 hadir, 1 izin, 3 poin, 105 menit)', function () use ($a) {
            $w = DB::table('v_weekly_activity_totals')->where('resident_id', $a->id)->where('week_start', '2026-09-14')->first();
            return (int) $w->hari_berkegiatan === 3 && (int) $w->total_kegiatan === 4 && (int) $w->total_hadir === 2
                && (int) $w->total_izin === 1 && (int) $w->total_poin === 3 && (int) $w->total_menit === 105;
        });
        $p4->update(['status' => 'hadir']);
        $this->check('[Kegiatan] admin ubah status ke hadir => poin mingguan ikut naik jadi 8', function () use ($a) {
            $w = DB::table('v_weekly_activity_totals')->where('resident_id', $a->id)->where('week_start', '2026-09-14')->first();
            return (int) $w->total_poin === 8 && (int) $w->total_menit === 195;
        });

        // ---- 8. Hak akses panel
        $this->check('[Akses] admin boleh masuk panel Filament', function () use ($admin) {
            return $admin->fresh()->canAccessPanel(\Filament\Facades\Filament::getPanel('admin')) === true;
        }, 'Pastikan User.php dari paket terpasang');
        $this->check('[Akses] penghuni DITOLAK dari panel Filament', function () use ($ua) {
            return $ua->fresh()->canAccessPanel(\Filament\Facades\Filament::getPanel('admin')) === false;
        });

        // ---- 9. Hapus akun => data terkait ikut terhapus (cascade)
        $ra = $a->id;
        $this->check('[Cascade] hapus akun penghuni menghapus isian, piket, foto, kegiatan miliknya', function () use ($ua, $ra) {
            $ua->delete();
            return Resident::find($ra) === null
                && HabitLog::where('resident_id', $ra)->count() === 0
                && DutySchedule::where('resident_id', $ra)->count() === 0
                && Photo::where('resident_id', $ra)->count() === 0
                && ActivityParticipant::where('resident_id', $ra)->count() === 0;
        }, 'Cek aturan foreign key (cascade) pada migration');
    }
}
