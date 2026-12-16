<?php

namespace Tests\Feature;

use App\Filament\Pages\Auth\EditProfile;
use App\Filament\Resources\DutySchedules\DutyScheduleResource;
use App\Filament\Resources\Rooms\Pages\CreateRoom;
use App\Filament\Resources\Rooms\RoomResource;
use App\Models\DutySchedule;
use App\Models\DutyTask;
use App\Models\Habit;
use App\Models\HabitTarget;
use App\Models\PasswordResetRequest;
use App\Models\Resident;
use App\Models\Room;
use App\Models\Spv;
use App\Models\User;
use App\Support\Asrama\Wib;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class AsramaAuthAndSpvFeaturesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Filament::setCurrentPanel(Filament::getPanel('admin'));
    }

    public function test_spv_cannot_access_spv_management_in_admin_panel(): void
    {
        $spv = User::factory()->spv()->create();

        $this->actingAs($spv)
            ->get('/admin/spvs')
            ->assertForbidden();
    }

    public function test_duty_schedules_are_read_only_in_admin_and_managed_in_spv_panel(): void
    {
        $admin = User::factory()->admin()->create();
        $spv = User::factory()->spv()->create();
        $residentUser = User::factory()->create(['role' => 'penghuni']);
        $resident = Resident::create([
            'user_id' => $residentUser->id,
            'full_name' => 'Santri Uji',
            'origin_city' => 'Surabaya',
            'campus' => 'ITS',
            'study_program' => 'S1-Informatika',
            'batch_year' => 2025,
            'status' => 'aktif',
        ]);
        $task = DutyTask::create(['name' => 'Menyapu Lorong', 'is_active' => true]);

        $this->actingAs($spv)
            ->post(route('spv.jadwal.store'), [
                'resident_id' => $resident->id,
                'duty_task_id' => $task->id,
                'duty_date' => '2026-12-07',
            ])
            ->assertRedirect(route('spv.jadwal', ['tanggal' => '2026-12-07']));

        $schedule = DutySchedule::firstOrFail();

        $this->actingAs($admin);
        $this->assertFalse(DutyScheduleResource::canCreate());
        $this->assertFalse(DutyScheduleResource::canEdit($schedule));
        $this->assertFalse(DutyScheduleResource::canDelete($schedule));

        $this->get('/admin/duty-schedules')
            ->assertOk()
            ->assertSee('Santri Uji')
            ->assertSee('Menyapu Lorong');

        $this->get('/admin/duty-schedules/create')->assertNotFound();
    }

    public function test_admin_can_change_own_password_via_filament_profile(): void
    {
        $admin = User::factory()->admin()->create([
            'password' => 'admin-lama-123',
        ]);

        $this->actingAs($admin)
            ->get('/admin/profile')
            ->assertOk();

        Livewire::actingAs($admin)
            ->test(EditProfile::class)
            ->fillForm([
                'name' => $admin->name,
                'username' => $admin->username,
                'email' => $admin->email,
                'password' => 'admin-baru-456',
                'passwordConfirmation' => 'admin-baru-456',
                'currentPassword' => 'admin-lama-123',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertTrue(Hash::check('admin-baru-456', $admin->fresh()->password));
    }

    public function test_admin_logout_redirects_to_main_login_page(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('filament.admin.auth.logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_spv_can_change_own_password_directly_and_syncs_spvs_table(): void
    {
        $spv = User::factory()->spv()->create([
            'password' => 'spv-lama-123',
        ]);
        $spvProfile = Spv::create([
            'user_id' => $spv->id,
            'full_name' => $spv->name,
            'position' => 'Supervisor',
            'status' => 'aktif',
            'password' => 'spv-lama-123',
        ]);

        $this->actingAs($spv)
            ->get(route('spv.password'))
            ->assertOk()
            ->assertSee('tanpa memerlukan persetujuan');

        $this->actingAs($spv)
            ->from(route('spv.password'))
            ->put(route('spv.password.update'), [
                'current_password' => 'salah-sandi',
                'password' => 'spv-baru-456',
                'password_confirmation' => 'spv-baru-456',
            ])
            ->assertSessionHasErrors('current_password');

        $this->actingAs($spv)
            ->put(route('spv.password.update'), [
                'current_password' => 'spv-lama-123',
                'password' => 'spv-baru-456',
                'password_confirmation' => 'spv-baru-456',
            ])
            ->assertSessionHasNoErrors();

        $this->assertTrue(Hash::check('spv-baru-456', $spv->fresh()->password));
        $this->assertTrue(Hash::check('spv-baru-456', $spvProfile->fresh()->password));
    }

    public function test_penghuni_can_change_own_password_when_logged_in(): void
    {
        $user = User::factory()->create([
            'role' => 'penghuni',
            'password' => 'santri-lama-123',
        ]);

        $this->actingAs($user)
            ->get(route('app.password'))
            ->assertOk();

        $this->actingAs($user)
            ->put(route('app.password.update'), [
                'current_password' => 'santri-lama-123',
                'password' => 'santri-baru-456',
                'password_confirmation' => 'santri-baru-456',
            ])
            ->assertSessionHasNoErrors();

        $this->assertTrue(Hash::check('santri-baru-456', $user->fresh()->password));
    }

    public function test_penghuni_forgot_password_queues_request_for_spv_and_spv_can_resolve_it(): void
    {
        $spv = User::factory()->spv()->create();
        $admin = User::factory()->admin()->create(['username' => 'admin.utama']);
        $penghuniUser = User::factory()->create([
            'username' => 'santri.lupa',
            'role' => 'penghuni',
            'password' => 'sandi-lama-123',
        ]);
        Resident::create([
            'user_id' => $penghuniUser->id,
            'full_name' => 'Santri Lupa Sandi',
            'origin_city' => 'Malang',
            'campus' => 'PENS',
            'study_program' => 'D4-TI',
            'batch_year' => 2024,
            'status' => 'aktif',
        ]);

        // Admin/SPV accounts cannot be queued via resident forgot-password endpoint
        $this->post(route('asrama.password.forgot'), [
            'forgot_username' => $admin->username,
            'note' => 'Coba-coba',
        ])->assertRedirect(route('login'));
        $this->assertSame(0, PasswordResetRequest::count());

        // Resident request creates one pending ticket and deduplicates repeated submissions
        $this->post(route('asrama.password.forgot'), [
            'forgot_username' => 'santri.lupa',
            'note' => 'WA 08123456789',
        ])->assertRedirect(route('login'));

        $this->post(route('asrama.password.forgot'), [
            'forgot_username' => 'santri.lupa',
            'note' => 'Kamar B1 - WA 08123456789',
        ])->assertRedirect(route('login'));

        $this->assertSame(1, PasswordResetRequest::pending()->count());
        $resetRequest = PasswordResetRequest::firstOrFail();
        $this->assertSame('Kamar B1 - WA 08123456789', $resetRequest->note);

        // SPV sees notification on dashboard & request card on penghuni page
        $this->actingAs($spv)
            ->get(route('spv.home'))
            ->assertOk()
            ->assertSee('1 permintaan reset kata sandi penghuni');

        $this->actingAs($spv)
            ->get(route('spv.penghuni'))
            ->assertOk()
            ->assertSee('Permintaan Reset Kata Sandi (1)')
            ->assertSee('Kamar B1 - WA 08123456789');

        // SPV resets resident password
        $this->actingAs($spv)
            ->post(route('spv.penghuni.reset.resolve', $resetRequest), [
                'password' => 'sandi-baru-spv',
            ])
            ->assertSessionHasNoErrors();

        $resetRequest->refresh();
        $this->assertSame('selesai', $resetRequest->status);
        $this->assertSame($spv->id, $resetRequest->handled_by);
        $this->assertTrue(Hash::check('sandi-baru-spv', $penghuniUser->fresh()->password));

        // Resident can now log in with the new password set by SPV
        $this->post(route('asrama.login.submit'), [
            'username' => 'santri.lupa',
            'password' => 'sandi-baru-spv',
        ])->assertRedirect('/app');
    }

    public function test_admin_adds_rooms_and_spv_manages_rooms_without_creating_new_ones(): void
    {
        $admin = User::factory()->admin()->create();
        $spv = User::factory()->spv()->create();
        $residentUser = User::factory()->create(['role' => 'penghuni']);
        $resident = Resident::create([
            'user_id' => $residentUser->id,
            'full_name' => 'Santri Kamar',
            'origin_city' => 'Gresik',
            'campus' => 'PENS',
            'study_program' => 'D4-TI',
            'batch_year' => 2025,
            'status' => 'aktif',
        ]);

        // Admin creates room in Filament
        Livewire::actingAs($admin)
            ->test(CreateRoom::class)
            ->fillForm([
                'room_number' => 'B1',
                'capacity' => 2,
                'notes' => 'Lantai 2',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $room = Room::where('room_number', 'B1')->firstOrFail();

        // Admin cannot edit room directly in Filament (management is in SPV)
        $this->actingAs($admin);
        $this->assertFalse(RoomResource::canEdit($room));

        // SPV cannot create room via SPV panel (no POST /spv/kamar route)
        $this->actingAs($spv)
            ->post('/spv/kamar', ['room_number' => 'B2', 'capacity' => 2])
            ->assertMethodNotAllowed();

        // SPV manages room capacity, notes, maintenance, and resident assignment
        $this->actingAs($spv)
            ->get(route('spv.kamar'))
            ->assertOk()
            ->assertSee('Kamar B1');

        $this->actingAs($spv)
            ->put(route('spv.kamar.update', $room), [
                'capacity' => 1,
                'is_under_maintenance' => 0,
                'notes' => 'Lantai 2 Pojok',
            ])
            ->assertSessionHasNoErrors();

        $room->refresh();
        $this->assertSame(1, $room->capacity);
        $this->assertSame('Lantai 2 Pojok', $room->notes);

        // Assign resident to room
        $this->actingAs($spv)
            ->post(route('spv.kamar.assign', $room), [
                'resident_id' => $resident->id,
            ])
            ->assertSessionHas('toast');

        $this->assertSame($room->id, $resident->fresh()->room_id);

        // Remove resident from room
        $this->actingAs($spv)
            ->delete(route('spv.kamar.remove', [$room, $resident]))
            ->assertSessionHas('toast');

        $this->assertNull($resident->fresh()->room_id);
    }

    public function test_spv_can_update_and_delete_habit_targets(): void
    {
        $spv = User::factory()->spv()->create();
        $habit = Habit::create([
            'name' => 'Tilawah',
            'type' => 'count',
            'unit' => 'halaman',
            'sort_order' => 1,
            'is_active' => true,
        ]);
        $target = HabitTarget::create([
            'habit_id' => $habit->id,
            'effective_from' => '2026-09-01',
            'target_value' => 4,
            'target_period' => 'harian',
            'label' => 'min 4 halaman',
        ]);

        $this->actingAs($spv)
            ->get(route('spv.habit'))
            ->assertOk()
            ->assertSee('Berlaku sekarang')
            ->assertSee('Ubah target ini');

        $this->actingAs($spv)
            ->put(route('spv.habit.target.update', [$habit, $target]), [
                'effective_from' => '2026-09-01',
                'target_value' => 5,
                'target_period' => 'harian',
                'label' => 'min 5 halaman',
            ])
            ->assertSessionHasNoErrors();

        $target->refresh();
        $this->assertSame(5.0, (float) $target->target_value);
        $this->assertSame('min 5 halaman', $target->label);

        $this->actingAs($spv)
            ->delete(route('spv.habit.target.destroy', [$habit, $target]))
            ->assertSessionHas('toast');

        $this->assertDatabaseMissing('habit_targets', ['id' => $target->id]);
    }

    public function test_spv_changing_habit_sort_order_shifts_other_habits_without_duplicates(): void
    {
        $spv = User::factory()->spv()->create();
        $h1 = Habit::create(['name' => 'Sholat Jamaah', 'type' => 'boolean', 'sort_order' => 2, 'is_active' => true]);
        $h2 = Habit::create(['name' => 'Dzikir Pagi', 'type' => 'boolean', 'sort_order' => 2, 'is_active' => true]);
        $h3 = Habit::create(['name' => 'Tahajud', 'type' => 'boolean', 'sort_order' => 3, 'is_active' => true]);

        // Move h1 to position 2 (healing existing duplicate 2s and swapping h1 with h2)
        $this->actingAs($spv)
            ->put(route('spv.habit.update', $h1), [
                'name' => $h1->name,
                'type' => 'boolean',
                'sort_order' => 2,
                'is_active' => 1,
            ])
            ->assertSessionHasNoErrors();

        $this->assertSame(
            [$h2->id => 1, $h1->id => 2, $h3->id => 3],
            Habit::orderBy('sort_order')->pluck('sort_order', 'id')->all(),
        );

        // Move h3 from position 3 to position 1
        $this->actingAs($spv)
            ->put(route('spv.habit.update', $h3), [
                'name' => $h3->name,
                'type' => 'boolean',
                'sort_order' => 1,
                'is_active' => 1,
            ])
            ->assertSessionHasNoErrors();

        $this->assertSame(
            [$h3->id => 1, $h2->id => 2, $h1->id => 3],
            Habit::orderBy('sort_order')->pluck('sort_order', 'id')->all(),
        );

        // Insert a new habit at position 2 shifts existing items >= 2 down
        $this->actingAs($spv)
            ->post(route('spv.habit.store'), [
                'name' => 'Dhuha',
                'type' => 'boolean',
                'sort_order' => 2,
                'is_active' => 1,
            ])
            ->assertSessionHasNoErrors();

        $h4 = Habit::where('name', 'Dhuha')->firstOrFail();
        $this->assertSame(
            [$h3->id => 1, $h4->id => 2, $h2->id => 3, $h1->id => 4],
            Habit::orderBy('sort_order')->pluck('sort_order', 'id')->all(),
        );

        // Move h4 up via quick move button
        $this->actingAs($spv)
            ->post(route('spv.habit.move', $h4), ['direction' => 'up'])
            ->assertSessionHasNoErrors();

        $this->assertSame(
            [$h4->id => 1, $h3->id => 2, $h2->id => 3, $h1->id => 4],
            Habit::orderBy('sort_order')->pluck('sort_order', 'id')->all(),
        );
    }

    private function makeTestJpeg(string $name, int $seed): UploadedFile
    {
        $im = imagecreatetruecolor(40, 40);
        imagefilledrectangle($im, 0, 0, 40, 40, imagecolorallocate($im, $seed * 37 % 255, 90, 140));
        imagestring($im, 2, 2, 2, (string) $seed, imagecolorallocate($im, 255, 255, 255));
        $path = tempnam(sys_get_temp_dir(), 'jp').'.jpg';
        imagejpeg($im, $path);

        return new UploadedFile($path, $name, 'image/jpeg', null, true);
    }

    public function test_spv_can_approve_and_reject_duty_schedules_and_rejected_history_is_preserved_after_resubmission(): void
    {
        Storage::fake('public');

        $spv = User::factory()->spv()->create(['name' => 'SPV Piket']);
        $penghuniUser = User::factory()->create(['role' => 'penghuni']);
        $resident = Resident::create([
            'user_id' => $penghuniUser->id,
            'full_name' => 'Santri Piket',
            'origin_city' => 'Surabaya',
            'campus' => 'ITS',
            'study_program' => 'S1-Elektro',
            'batch_year' => 2025,
            'status' => 'aktif',
        ]);
        $task = DutyTask::create(['name' => 'Menyapu Halaman', 'is_active' => true]);
        $today = Wib::today()->toDateString();

        $schedule = DutySchedule::create([
            'resident_id' => $resident->id,
            'duty_task_id' => $task->id,
            'duty_date' => $today,
            'status' => 'dijadwalkan',
        ]);

        // Attempt #1 submitted by resident
        $tokens1 = $this->actingAs($penghuniUser)
            ->postJson(route('app.piket.token'), ['count' => 2])
            ->assertOk()
            ->json('tokens');

        $this->actingAs($penghuniUser)
            ->postJson(route('app.piket.store'), [
                'photos' => [$this->makeTestJpeg('a1.jpg', 11), $this->makeTestJpeg('a2.jpg', 12)],
                'tokens' => $tokens1,
                'note' => 'Sudah disapu bersih',
            ])
            ->assertOk();

        // Penghuni cannot call SPV verify endpoints
        $this->actingAs($penghuniUser)
            ->post(route('spv.verifikasi.approve', $schedule))
            ->assertRedirect('/app');

        // SPV sees pending verification on dashboard and verification page
        $this->actingAs($spv)
            ->get(route('spv.home'))
            ->assertOk()
            ->assertDontSee('Belum tersedia');

        $this->actingAs($spv)
            ->get(route('spv.verifikasi', ['tanggal' => $today, 'status' => 'menunggu']))
            ->assertOk()
            ->assertSee('Santri Piket')
            ->assertSee('Sudah disapu bersih')
            ->assertSee('Menunggu Verifikasi');

        // Reject requires verification_note
        $this->actingAs($spv)
            ->from(route('spv.verifikasi', ['tanggal' => $today]))
            ->post(route('spv.verifikasi.reject', $schedule), ['verification_note' => ''])
            ->assertRedirect(route('spv.verifikasi', ['tanggal' => $today]))
            ->assertSessionHasErrors([
                'verification_note' => 'Alasan penolakan wajib diisi.',
            ]);

        // Reject Attempt #1 with reason
        $this->actingAs($spv)
            ->post(route('spv.verifikasi.reject', $schedule), [
                'verification_note' => 'Foto sudut belakang belum terlihat',
            ])
            ->assertSessionHas('toast');

        $schedule->refresh();
        $this->assertSame('ditolak', $schedule->verification_status);
        $this->assertSame($spv->id, $schedule->verified_by);
        $this->assertSame('Foto sudut belakang belum terlihat', $schedule->verification_note);

        // Once rejected, SPV cannot re-verify (approve or reject again) the same verified submission
        $this->actingAs($spv)
            ->post(route('spv.verifikasi.approve', $schedule))
            ->assertSessionHas('error');

        $this->assertSame('ditolak', $schedule->fresh()->verification_status);

        // Resident sees rejection alert and resubmits Attempt #2 with fresh camera photos
        $this->actingAs($penghuniUser)
            ->get(route('app.piket'))
            ->assertOk()
            ->assertSee('Laporan piket sebelumnya ditolak oleh SPV')
            ->assertSee('Foto sudut belakang belum terlihat');

        $tokens2 = $this->actingAs($penghuniUser)
            ->postJson(route('app.piket.token'), ['count' => 2])
            ->assertOk()
            ->json('tokens');

        $this->actingAs($penghuniUser)
            ->postJson(route('app.piket.store'), [
                'photos' => [$this->makeTestJpeg('b1.jpg', 21), $this->makeTestJpeg('b2.jpg', 22)],
                'tokens' => $tokens2,
                'note' => 'Perbaikan foto sudut belakang',
            ])
            ->assertOk();

        // SPV approves Attempt #2 once
        $this->actingAs($spv)
            ->post(route('spv.verifikasi.approve', $schedule))
            ->assertSessionHas('toast');

        $schedule->refresh();
        $this->assertSame('selesai', $schedule->status);
        $this->assertSame('disetujui', $schedule->verification_status);
        $this->assertCount(2, $schedule->submissions);

        $firstAttempt = $schedule->submissions->firstWhere('attempt', 1);
        $secondAttempt = $schedule->submissions->firstWhere('attempt', 2);
        $this->assertSame('ditolak', $firstAttempt->verification_status);
        $this->assertSame('Foto sudut belakang belum terlihat', $firstAttempt->verification_note);
        $this->assertCount(2, $firstAttempt->photos);
        $this->assertSame('disetujui', $secondAttempt->verification_status);
        $this->assertCount(2, $secondAttempt->photos);

        // Once approved, SPV cannot reject or approve again
        $this->actingAs($spv)
            ->post(route('spv.verifikasi.reject', $schedule), [
                'verification_note' => 'Coba tolak setelah disetujui',
            ])
            ->assertSessionHas('error');

        // SPV verification page preserves rejected attempt in history and under status=ditolak filter
        $this->actingAs($spv)
            ->get(route('spv.verifikasi', ['tanggal' => $today, 'status' => 'ditolak']))
            ->assertOk()
            ->assertSee('Verifikasi Selesai · Disetujui')
            ->assertSee('Riwayat Pengiriman Sebelumnya (1)')
            ->assertSee('Foto sudut belakang belum terlihat')
            ->assertDontSee('Kirim Penolakan');

        // Resident history shows BOTH Attempt #2 (Disetujui) and Attempt #1 (Ditolak + reason)
        $this->actingAs($penghuniUser)
            ->get(route('app.piket'))
            ->assertOk()
            ->assertSee('sudah disetujui oleh SPV')
            ->assertSee('Pengiriman #2')
            ->assertSee('Pengiriman #1')
            ->assertSee('Ditolak')
            ->assertSee('Foto sudut belakang belum terlihat');
    }
}
