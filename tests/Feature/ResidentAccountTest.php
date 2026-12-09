<?php

namespace Tests\Feature;

use App\Filament\Resources\Residents\Pages\CreateResident;
use App\Filament\Resources\Residents\Pages\EditResident;
use App\Models\Resident;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class ResidentAccountTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::create(['name' => 'Admin', 'username' => 'admin', 'password' => 'secret-admin', 'role' => 'admin', 'is_active' => true]);
    }

    private function payload(array $over = []): array
    {
        return $over + [
            'full_name' => 'Budi Santoso', 'username' => 'budi.santoso', 'password' => 'rahasia-budi',
            'origin_city' => 'Surabaya', 'campus' => 'PENS', 'study_program' => 'D4 Informatika',
            'batch_year' => 2025, 'status' => 'aktif',
        ];
    }

    public function test_admin_creates_resident_with_account_and_resident_can_login(): void
    {
        $this->actingAs($this->admin());

        Livewire::test(CreateResident::class)->fillForm($this->payload())->call('create')->assertHasNoFormErrors();

        $user = User::where('username', 'budi.santoso')->firstOrFail();
        $this->assertSame('penghuni', $user->role);
        $this->assertTrue($user->is_active);
        $this->assertTrue(Hash::check('rahasia-budi', $user->password));
        $this->assertSame($user->id, Resident::where('full_name', 'Budi Santoso')->firstOrFail()->user_id);

        auth()->logout();
        $this->post('/masuk', ['username' => 'budi.santoso', 'password' => 'rahasia-budi'])->assertRedirect('/app');
        $this->assertAuthenticatedAs($user);
        $this->get('/app')->assertOk();
    }

    public function test_password_and_username_required_validation(): void
    {
        $this->actingAs($this->admin());
        Livewire::test(CreateResident::class)
            ->fillForm($this->payload(['password' => '', 'username' => '']))
            ->call('create')->assertHasFormErrors(['password' => 'required', 'username' => 'required']);
        Livewire::test(CreateResident::class)
            ->fillForm($this->payload(['password' => 'pendek']))
            ->call('create')->assertHasFormErrors(['password']);
    }

    public function test_username_must_be_unique(): void
    {
        $this->actingAs($this->admin());
        Livewire::test(CreateResident::class)->fillForm($this->payload())->call('create')->assertHasNoFormErrors();
        Livewire::test(CreateResident::class)->fillForm($this->payload(['full_name' => 'Lain']))->call('create')
            ->assertHasFormErrors(['username']);
    }

    public function test_edit_keeps_password_when_blank_and_changes_when_filled(): void
    {
        $this->actingAs($this->admin());
        Livewire::test(CreateResident::class)->fillForm($this->payload())->call('create');
        $resident = Resident::firstOrFail();
        $user = $resident->user;

        Livewire::test(EditResident::class, ['record' => $resident->getRouteKey()])
            ->assertFormSet(['username' => 'budi.santoso'])
            ->fillForm(['full_name' => 'Budi Baru', 'username' => 'budi.baru', 'password' => ''])
            ->call('save')->assertHasNoFormErrors();
        $user->refresh();
        $this->assertSame('budi.baru', $user->username);
        $this->assertSame('Budi Baru', $user->name);
        $this->assertTrue(Hash::check('rahasia-budi', $user->password));

        Livewire::test(EditResident::class, ['record' => $resident->getRouteKey()])
            ->fillForm(['password' => 'password-baru-1'])->call('save')->assertHasNoFormErrors();
        $this->assertTrue(Hash::check('password-baru-1', $user->refresh()->password));
    }

    public function test_setting_status_keluar_deactivates_login(): void
    {
        $this->actingAs($this->admin());
        Livewire::test(CreateResident::class)->fillForm($this->payload())->call('create');
        $resident = Resident::firstOrFail();

        Livewire::test(EditResident::class, ['record' => $resident->getRouteKey()])
            ->fillForm(['status' => 'keluar'])->call('save')->assertHasNoFormErrors();
        $this->assertFalse($resident->user->refresh()->is_active);

        auth()->logout();
        $this->post('/masuk', ['username' => 'budi.santoso', 'password' => 'rahasia-budi'])->assertSessionHasErrors('username');
        $this->assertGuest();
    }

    public function test_admin_resident_list_shows_account_name(): void
    {
        $this->actingAs($this->admin());
        Livewire::test(CreateResident::class)->fillForm($this->payload())->call('create');
        $this->get('/admin/residents')->assertOk()->assertSee('budi.santoso');
    }
}
