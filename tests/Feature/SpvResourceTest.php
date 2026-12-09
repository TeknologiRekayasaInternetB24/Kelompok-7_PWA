<?php

namespace Tests\Feature;

use App\Filament\Resources\Spvs\Pages\CreateSpv;
use App\Filament\Resources\Spvs\Pages\EditSpv;
use App\Models\Spv;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class SpvResourceTest extends TestCase
{
    use RefreshDatabase;

    public function test_spv_create_and_edit_use_four_fields_and_manage_pengurus_user(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'username' => 'admin',
            'email' => 'admin@asrama.test',
            'password' => 'secret',
            'role' => 'admin',
            'is_active' => true,
        ]);

        $this->actingAs($admin);

        Livewire::test(CreateSpv::class)
            ->fillForm([
                'full_name' => 'SPV Baru',
                'username' => 'spv.baru',
                'password' => 'rahasia-spv',
                'position' => 'Koordinator Asrama',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $user = User::where('username', 'spv.baru')->first();
        $this->assertNotNull($user);
        $this->assertSame('pengurus', $user->role);
        $this->assertTrue($user->is_active);
        $this->assertTrue(Hash::check('rahasia-spv', $user->password));

        $spv = Spv::where('user_id', $user->id)->first();
        $this->assertNotNull($spv);
        $this->assertSame('SPV Baru', $spv->full_name);
        $this->assertSame('Koordinator Asrama', $spv->position);
        $this->assertTrue(Hash::check('rahasia-spv', $spv->password));

        Livewire::test(EditSpv::class, ['record' => $spv->getRouteKey()])
            ->fillForm([
                'full_name' => 'SPV Diubah',
                'username' => 'spv.baru',
                'position' => 'Pembina Asrama',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $spv->refresh();
        $user->refresh();
        $this->assertSame('SPV Diubah', $spv->full_name);
        $this->assertSame('Pembina Asrama', $spv->position);
        $this->assertTrue(Hash::check('rahasia-spv', $spv->password));

        $this->get('/admin/spvs')
            ->assertStatus(200)
            ->assertSee('SPV Diubah')
            ->assertSee('spv.baru')
            ->assertSee('Pembina Asrama');
    }
}
