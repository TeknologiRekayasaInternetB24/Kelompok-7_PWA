<?php

namespace Tests\Feature;

use App\Models\DutySchedule;
use App\Models\DutyTask;
use App\Models\Habit;
use App\Models\HabitLog;
use App\Models\HabitTarget;
use App\Models\Photo;
use App\Models\PhotoCaptureToken;
use App\Models\Resident;
use App\Models\Room;
use App\Models\User;
use App\Support\Asrama\Wib;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AsramaFeaturesTest extends TestCase
{
    use RefreshDatabase;

    private User $spv;

    private User $pUser;

    private Resident $res;

    private Room $room;

    private Habit $habit;

    private DutyTask $task;

    protected function setUp(): void
    {
        parent::setUp();
        $this->spv = User::create(['name' => 'SPV', 'username' => 'spv1', 'password' => 'spv-pass-123', 'role' => 'pengurus', 'is_active' => true]);
        $this->room = Room::create(['room_number' => 'A1', 'capacity' => 4]);
        $this->pUser = User::create(['name' => 'Ani', 'username' => 'ani', 'password' => 'ani-pass-123', 'role' => 'penghuni', 'is_active' => true]);
        $this->res = Resident::create(['user_id' => $this->pUser->id, 'room_id' => $this->room->id, 'full_name' => 'Ani', 'origin_city' => 'Gresik',
            'campus' => 'ITS', 'study_program' => 'S1', 'batch_year' => 2025, 'status' => 'aktif']);
        $this->habit = Habit::create(['name' => 'Salat Subuh', 'type' => 'boolean', 'sort_order' => 1, 'is_active' => true]);
        HabitTarget::create(['habit_id' => $this->habit->id, 'effective_from' => '2020-01-01', 'target_value' => 1, 'target_period' => 'harian']);
        $this->task = DutyTask::create(['name' => 'Sapu Lantai', 'is_active' => true]);
    }

    // ---------- AUTH ----------
    public function test_login_page_and_wrong_password(): void
    {
        $this->get('/')->assertOk();
        $this->get('/masuk')->assertOk();
        $this->post('/masuk', ['username' => 'ani', 'password' => 'salah'])->assertSessionHasErrors('username');
        $this->post('/masuk', ['username' => '', 'password' => ''])->assertSessionHasErrors(['username', 'password']);
    }

    public function test_role_routing_and_guest_redirect(): void
    {
        $this->get('/app')->assertRedirect('/masuk');
        $this->get('/spv')->assertRedirect('/masuk');
        $this->actingAs($this->pUser)->get('/spv')->assertRedirect('/app');
        $this->actingAs($this->spv)->get('/app')->assertRedirect('/spv');
        $this->post('/keluar')->assertRedirect('/masuk');
    }

    public function test_spv_login_and_logout(): void
    {
        $this->post('/masuk', ['username' => 'spv1', 'password' => 'spv-pass-123'])->assertRedirect('/spv');
        $this->post('/keluar')->assertRedirect('/masuk');
        $this->assertGuest();
    }

    public function test_inactive_user_cannot_access(): void
    {
        $this->pUser->update(['is_active' => false]);
        $this->post('/masuk', ['username' => 'ani', 'password' => 'ani-pass-123'])->assertSessionHasErrors('username');
        $this->actingAs($this->pUser)->get('/app')->assertRedirect('/masuk');
    }

    // ---------- PENGHUNI ----------
    public function test_penghuni_pages_render(): void
    {
        $this->actingAs($this->pUser);
        $this->get('/app')->assertOk();
        $this->get('/app/habit')->assertOk()->assertSee('Salat Subuh');
        $this->get('/app/habit?bulan='.Wib::today()->format('Y-m'))->assertOk();
        $this->get('/app/piket')->assertOk();
    }

    public function test_habit_save_and_validation(): void
    {
        $this->actingAs($this->pUser);
        $d = Wib::today()->toDateString();
        $this->post('/app/habit', ['tanggal' => $d, 'nilai' => [$this->habit->id => 1]])->assertRedirect();
        $log = HabitLog::where('resident_id', $this->res->id)->firstOrFail();
        $this->assertTrue($log->is_done);

        $this->post('/app/habit', ['tanggal' => $d, 'nilai' => [$this->habit->id => 0]]);
        $this->assertFalse($log->refresh()->is_done);
        $this->assertSame(1, HabitLog::count());

        $this->post('/app/habit', ['tanggal' => Wib::today()->addDay()->toDateString()])->assertSessionHasErrors('tanggal');
        $this->post('/app/habit', ['tanggal' => Wib::today()->subDays(61)->toDateString()])->assertSessionHasErrors('tanggal');
        $this->post('/app/habit', ['tanggal' => $d, 'nilai' => [$this->habit->id => 1.5]])->assertSessionHasErrors('nilai.'.$this->habit->id);
    }

    public function test_piket_locked_when_not_scheduled(): void
    {
        $this->actingAs($this->pUser);
        $this->postJson('/app/piket/token', ['count' => 2])->assertForbidden();
        $this->postJson('/app/piket/bukti', [])->assertStatus(422);
    }

    private function jpeg(string $name, int $seed): UploadedFile
    {
        $im = imagecreatetruecolor(40, 40);
        imagefilledrectangle($im, 0, 0, 40, 40, imagecolorallocate($im, $seed * 30 % 255, 80, 120));
        imagestring($im, 2, 2, 2, (string) $seed, imagecolorallocate($im, 255, 255, 255));
        $p = tempnam(sys_get_temp_dir(), 'jp').'.jpg';
        imagejpeg($im, $p);

        return new UploadedFile($p, $name, 'image/jpeg', null, true);
    }

    public function test_piket_full_flow_with_camera_tokens(): void
    {
        Storage::fake('public');
        $s = DutySchedule::create(['resident_id' => $this->res->id, 'duty_task_id' => $this->task->id, 'duty_date' => Wib::today()->toDateString(), 'status' => 'dijadwalkan']);
        $this->actingAs($this->pUser);
        $this->get('/app/piket')->assertOk()->assertSee('Sapu Lantai');

        $tokens = $this->postJson('/app/piket/token', ['count' => 2])->assertOk()->json('tokens');
        $this->assertCount(2, $tokens);

        // token salah
        $this->postJson('/app/piket/bukti', ['photos' => [$this->jpeg('a.jpg', 1), $this->jpeg('b.jpg', 2)], 'tokens' => [str_repeat('x', 64), str_repeat('y', 64)]])
            ->assertStatus(422);
        // hanya 1 foto
        $this->postJson('/app/piket/bukti', ['photos' => [$this->jpeg('a.jpg', 1)], 'tokens' => [$tokens[0]]])->assertStatus(422);

        $this->postJson('/app/piket/bukti', ['photos' => [$this->jpeg('a.jpg', 3), $this->jpeg('b.jpg', 4)], 'tokens' => $tokens])
            ->assertOk()->assertJsonPath('message', 'Laporan piket terkirim.');
        $this->assertSame('selesai', $s->refresh()->status);
        $this->assertSame(2, Photo::count());
        $this->assertSame(2, PhotoCaptureToken::whereNotNull('used_at')->count());

        // tidak bisa kirim ulang
        $this->postJson('/app/piket/bukti', ['photos' => [$this->jpeg('a.jpg', 5), $this->jpeg('b.jpg', 6)], 'tokens' => $tokens])->assertForbidden();
    }

    public function test_piket_expired_token_and_duplicate_photo_rejected(): void
    {
        Storage::fake('public');
        DutySchedule::create(['resident_id' => $this->res->id, 'duty_task_id' => $this->task->id, 'duty_date' => Wib::today()->toDateString(), 'status' => 'dijadwalkan']);
        $this->actingAs($this->pUser);
        $tokens = $this->postJson('/app/piket/token', ['count' => 2])->json('tokens');
        PhotoCaptureToken::query()->update(['expires_at' => now()->subMinute()]);
        $this->postJson('/app/piket/bukti', ['photos' => [$this->jpeg('a.jpg', 7), $this->jpeg('b.jpg', 8)], 'tokens' => $tokens])
            ->assertStatus(422)->assertJsonPath('message', 'Sesi kamera kedaluwarsa. Ambil ulang foto.');
        $this->assertSame(0, Photo::count());
    }

    // ---------- SPV ----------
    public function test_spv_pages_render(): void
    {
        $this->actingAs($this->spv);
        foreach (['/spv', '/spv/rekap', '/spv/rekap/'.$this->res->id, '/spv/verifikasi', '/spv/jadwal', '/spv/penghuni', '/spv/penghuni/tambah',
            '/spv/penghuni/'.$this->res->id.'/edit', '/spv/habit', '/spv/rekap?status=belum', '/spv/rekap?status=sudah&kamar='.$this->room->id,
            '/spv/penghuni?q=ani&status=aktif', '/spv/verifikasi?status=selesai'] as $url) {
            $this->get($url)->assertOk();
        }
        $this->get('/spv/rekap/export')->assertOk()->assertHeader('content-type', 'text/csv; charset=UTF-8');
    }

    public function test_spv_resident_crud_with_account(): void
    {
        $this->actingAs($this->spv);
        $data = ['full_name' => 'Budi', 'username' => 'budi.x', 'password' => 'budi-pass-1', 'origin_city' => 'Kediri', 'campus' => 'PENS',
            'study_program' => 'D3', 'batch_year' => 2025, 'room_id' => $this->room->id];
        $this->post('/spv/penghuni', $data)->assertRedirect('/spv/penghuni');
        $this->assertSame('penghuni', User::where('username', 'budi.x')->value('role'));
        $this->post('/spv/penghuni', $data)->assertSessionHasErrors('username');
        $this->post('/spv/penghuni', ['password' => 'short'] + $data)->assertSessionHasErrors('password');

        $r = Resident::where('full_name', 'Budi')->firstOrFail();
        $this->put('/spv/penghuni/'.$r->id, ['password' => ''] + $data + [])->assertRedirect('/spv/penghuni');
        $this->put('/spv/penghuni/'.$r->id, ['full_name' => 'Budi 2', 'password' => 'budi-baru-99'] + $data)->assertRedirect('/spv/penghuni');
        $this->assertSame('Budi 2', $r->refresh()->full_name);

        $this->post('/spv/penghuni/'.$r->id.'/status')->assertRedirect();
        $this->assertSame('keluar', $r->refresh()->status);
        $this->assertFalse($r->user->refresh()->is_active);
        $this->post('/spv/penghuni/'.$r->id.'/status');
        $this->assertTrue($r->user->refresh()->is_active);

        auth()->logout();
        // Password tidak dapat diubah lewat form edit penghuni SPV (harus lewat pengajuan reset sandi)
        $this->post('/masuk', ['username' => 'budi.x', 'password' => 'budi-pass-1'])->assertRedirect('/app');
    }

    public function test_spv_schedule_crud_and_conflict(): void
    {
        $this->actingAs($this->spv);
        $d = Wib::today()->toDateString();
        $p = ['resident_id' => $this->res->id, 'duty_task_id' => $this->task->id, 'duty_date' => $d];
        $this->post('/spv/jadwal', $p)->assertRedirect();
        $this->assertSame(1, DutySchedule::count());
        $this->post('/spv/jadwal', $p)->assertSessionHasErrors('duty_date');
        $s = DutySchedule::first();
        $d2 = Wib::today()->addDay()->toDateString();
        $this->put('/spv/jadwal/'.$s->id, ['duty_date' => $d2] + $p)->assertRedirect();
        $this->assertSame($d2, $s->refresh()->duty_date->toDateString());
        $this->get('/spv/jadwal?tanggal='.$d2)->assertOk()->assertSee('Sapu Lantai');
        $this->delete('/spv/jadwal/'.$s->id)->assertRedirect();
        $this->assertSame(0, DutySchedule::count());
    }

    public function test_spv_cannot_delete_schedule_with_photos(): void
    {
        $s = DutySchedule::create(['resident_id' => $this->res->id, 'duty_task_id' => $this->task->id, 'duty_date' => Wib::today()->toDateString(), 'status' => 'selesai']);
        Photo::create(['resident_id' => $this->res->id, 'photoable_type' => DutySchedule::class, 'photoable_id' => $s->id, 'disk' => 'public',
            'path' => 'x.jpg', 'mime_type' => 'image/jpeg', 'size_bytes' => 1, 'sha256' => str_repeat('a', 64), 'capture_source' => 'camera', 'captured_at' => now()]);
        $this->actingAs($this->spv)->delete('/spv/jadwal/'.$s->id)->assertSessionHas('error');
        $this->assertSame(1, DutySchedule::count());
        $this->get('/spv/verifikasi')->assertOk();
    }

    public function test_spv_habit_settings(): void
    {
        $this->actingAs($this->spv);
        $this->post('/spv/habit', ['name' => 'Tahajud', 'type' => 'boolean', 'is_active' => 1])->assertRedirect();
        $h = Habit::where('name', 'Tahajud')->firstOrFail();
        $this->post('/spv/habit', ['name' => '', 'type' => 'x'])->assertSessionHasErrors(['name', 'type']);
        $this->put('/spv/habit/'.$h->id, ['name' => 'Tahajud 2', 'type' => 'count', 'unit' => 'rakaat', 'max_value' => 11, 'is_active' => 1])->assertRedirect();
        $this->assertSame('count', $h->refresh()->type);
        $this->post('/spv/habit/'.$h->id.'/target', ['effective_from' => '2026-01-01', 'target_value' => 2, 'target_period' => 'harian'])->assertRedirect();
        $this->assertSame(1, HabitTarget::where('habit_id', $h->id)->count());
        $this->post('/spv/habit/'.$h->id.'/target', ['effective_from' => 'bad', 'target_value' => -1, 'target_period' => 'x'])->assertSessionHasErrors();
    }

    public function test_penghuni_cannot_use_spv_endpoints(): void
    {
        $this->actingAs($this->pUser);
        $this->post('/spv/penghuni', [])->assertRedirect('/app');
        $this->post('/spv/habit', [])->assertRedirect('/app');
        $this->get('/spv/rekap/export')->assertRedirect('/app');
    }

    public function test_spv_dashboard_with_data(): void
    {
        HabitLog::create(['resident_id' => $this->res->id, 'habit_id' => $this->habit->id, 'log_date' => Wib::today()->toDateString(), 'value' => 1]);
        $this->actingAs($this->spv)->get('/spv')->assertOk();
        $this->get('/spv/rekap/export')->assertOk();
    }

    public function test_filament_admin_panel_access(): void
    {
        $this->get('/admin')->assertRedirect();
        $this->actingAs($this->pUser)->get('/admin')->assertForbidden();
        $admin = User::create(['name' => 'A', 'username' => 'adm', 'password' => 'adm-pass-123', 'role' => 'admin', 'is_active' => true]);
        $this->actingAs($admin);
        foreach (['/admin', '/admin/residents', '/admin/residents/create', '/admin/rooms', '/admin/habits', '/admin/habit-logs', '/admin/duty-tasks', '/admin/duty-schedules', '/admin/spvs'] as $u) {
            $this->get($u)->assertOk();
        }
    }
}
