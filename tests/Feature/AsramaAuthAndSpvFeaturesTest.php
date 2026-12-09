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
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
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
}
