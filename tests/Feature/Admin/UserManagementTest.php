<?php

namespace Tests\Feature\Admin;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_sidebar_renders_admin_menu_exclusively_for_super_admin(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();
        $projectAdmin = User::factory()->projectAdmin()->create();
        $staff = User::factory()->create(['role' => UserRole::Staff]);

        $this->actingAs($superAdmin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Administrasi')
            ->assertSee('Manajemen User')
            ->assertSee(route('admin.users.index'));

        foreach ([$projectAdmin, $staff] as $nonSuperAdmin) {
            $this->actingAs($nonSuperAdmin)
                ->get(route('dashboard'))
                ->assertOk()
                ->assertDontSee('Administrasi')
                ->assertDontSee('Manajemen User')
                ->assertDontSee(route('admin.users.index'));
        }
    }

    public function test_project_admin_and_staff_are_forbidden_from_all_user_management_endpoints(): void
    {
        $projectAdmin = User::factory()->projectAdmin()->create();
        $staff = User::factory()->create(['role' => UserRole::Staff]);
        $target = User::factory()->create();

        foreach ([$projectAdmin, $staff] as $restrictedUser) {
            $this->actingAs($restrictedUser)->get(route('admin.users.index'))->assertForbidden();
            $this->actingAs($restrictedUser)->get(route('admin.users.create'))->assertForbidden();
            $this->actingAs($restrictedUser)->post(route('admin.users.store'), [
                'name' => 'Illegal User',
                'email' => 'illegal@dot.co.id',
                'role' => UserRole::Staff->value,
                'password' => 'password123',
                'password_confirmation' => 'password123',
            ])->assertForbidden();
            $this->actingAs($restrictedUser)->get(route('admin.users.edit', $target))->assertForbidden();
            $this->actingAs($restrictedUser)->put(route('admin.users.update', $target), [
                'name' => 'Updated',
                'email' => $target->email,
                'role' => UserRole::Staff->value,
            ])->assertForbidden();
            $this->actingAs($restrictedUser)->patch(route('admin.users.toggle-active', $target))->assertForbidden();
            $this->actingAs($restrictedUser)->delete(route('admin.users.destroy', $target))->assertForbidden();
        }
    }

    public function test_super_admin_user_index_displays_active_users_by_default_and_supports_filters(): void
    {
        $superAdmin = User::factory()->superAdmin()->create(['name' => 'Super Admin Utama']);
        User::factory()->create(['name' => 'Budi Aktif', 'is_active' => true]);
        User::factory()->inactive()->create(['name' => 'Siti Nonaktif', 'email' => 'siti@dot.co.id']);

        $this->actingAs($superAdmin)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee('Budi Aktif')
            ->assertDontSee('Siti Nonaktif');

        $this->actingAs($superAdmin)
            ->get(route('admin.users.index', ['status' => 'inactive']))
            ->assertOk()
            ->assertSee('Siti Nonaktif')
            ->assertDontSee('Budi Aktif');

        $this->actingAs($superAdmin)
            ->get(route('admin.users.index', ['status' => 'all', 'q' => 'siti']))
            ->assertOk()
            ->assertSee('Siti Nonaktif')
            ->assertDontSee('Budi Aktif');
    }

    public function test_super_admin_can_create_project_admin_and_staff_users(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();

        $this->actingAs($superAdmin)->get(route('admin.users.create'))->assertOk();
        $this->actingAs($superAdmin)->get(route('admin.users.edit', $superAdmin))->assertOk();

        $response = $this->actingAs($superAdmin)->post(route('admin.users.store'), [
            'name' => 'PM Baru',
            'email' => 'pm@dot.co.id',
            'role' => UserRole::ProjectAdmin->value,
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'is_active' => '1',
        ]);

        $response->assertRedirect(route('admin.users.index', ['status' => 'active']));
        $this->assertDatabaseHas('users', [
            'name' => 'PM Baru',
            'email' => 'pm@dot.co.id',
            'role' => UserRole::ProjectAdmin->value,
            'is_active' => true,
        ]);
    }

    public function test_super_admin_can_update_user_without_overwriting_password_when_blank(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();
        $target = User::factory()->create([
            'name' => 'Nama Lama',
            'email' => 'lama@dot.co.id',
            'role' => UserRole::Staff,
            'password' => 'rahasia-awal',
        ]);

        $response = $this->actingAs($superAdmin)->put(route('admin.users.update', $target), [
            'name' => 'Nama Baru',
            'email' => 'baru@dot.co.id',
            'role' => UserRole::ProjectAdmin->value,
            'password' => '',
            'password_confirmation' => '',
            'is_active' => '1',
        ]);

        $response->assertRedirect(route('admin.users.index', ['status' => 'active']));

        $target->refresh();
        $this->assertSame('Nama Baru', $target->name);
        $this->assertSame('baru@dot.co.id', $target->email);
        $this->assertSame(UserRole::ProjectAdmin, $target->role);
        $this->assertTrue(Hash::check('rahasia-awal', $target->password));
    }

    public function test_super_admin_can_toggle_another_users_active_status(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();
        $target = User::factory()->create(['is_active' => true]);

        $this->actingAs($superAdmin)
            ->patch(route('admin.users.toggle-active', $target))
            ->assertRedirect();

        $this->assertFalse($target->fresh()->is_active);

        $this->actingAs($superAdmin)
            ->patch(route('admin.users.toggle-active', $target))
            ->assertRedirect();

        $this->assertTrue($target->fresh()->is_active);
    }

    public function test_super_admin_cannot_deactivate_demote_or_delete_own_account(): void
    {
        $superAdmin = User::factory()->superAdmin()->create(['is_active' => true]);

        $this->actingAs($superAdmin)
            ->patch(route('admin.users.toggle-active', $superAdmin))
            ->assertRedirect()
            ->assertSessionHas('error');
        $this->assertTrue($superAdmin->fresh()->is_active);

        $this->actingAs($superAdmin)
            ->from(route('admin.users.edit', $superAdmin))
            ->put(route('admin.users.update', $superAdmin), [
                'name' => $superAdmin->name,
                'email' => $superAdmin->email,
                'role' => UserRole::ProjectAdmin->value,
                'is_active' => '0',
            ])
            ->assertRedirect(route('admin.users.edit', $superAdmin))
            ->assertSessionHasErrors(['is_active', 'role']);

        $this->assertTrue($superAdmin->fresh()->is_active);
        $this->assertSame(UserRole::SuperAdmin, $superAdmin->fresh()->role);

        $this->actingAs($superAdmin)
            ->delete(route('admin.users.destroy', $superAdmin))
            ->assertRedirect()
            ->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $superAdmin->id]);
    }

    public function test_super_admin_can_delete_another_user(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();
        $target = User::factory()->create();

        $this->actingAs($superAdmin)
            ->delete(route('admin.users.destroy', $target))
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseMissing('users', ['id' => $target->id]);
    }
}
