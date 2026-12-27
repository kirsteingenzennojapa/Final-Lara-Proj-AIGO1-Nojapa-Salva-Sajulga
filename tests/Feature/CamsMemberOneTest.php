<?php

namespace Tests\Feature;

use App\Models\Patient;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CamsMemberOneTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_dashboard(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_login_accepts_valid_credentials(): void
    {
        $user = User::factory()->create(['role' => 'staff']);

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect('/dashboard');
    }

    public function test_registration_always_creates_staff_and_ignores_role(): void
    {
        $this->post('/register', [
            'name' => 'New Staff',
            'email' => 'newstaff@example.test',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'role' => 'admin',
        ]);

        $this->assertDatabaseHas('users', [
            'email' => 'newstaff@example.test',
            'role' => 'staff',
        ]);
    }

    public function test_staff_cannot_access_user_management(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);

        $this->actingAs($staff)->get('/users')->assertForbidden();
    }

    public function test_admin_can_create_and_update_users(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->post('/users', [
            'name' => 'Created Staff',
            'email' => 'created@example.test',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'role' => 'staff',
        ])->assertRedirect('/users');

        $created = User::where('email', 'created@example.test')->firstOrFail();

        $this->actingAs($admin)->patch("/users/{$created->id}", [
            'name' => 'Updated Staff',
            'email' => 'updated@example.test',
            'password' => '',
            'password_confirmation' => '',
            'role' => 'staff',
        ])->assertRedirect('/users');

        $this->assertSame('Updated Staff', $created->fresh()->name);
    }

    public function test_admin_cannot_delete_self(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->delete("/users/{$admin->id}")
            ->assertSessionHasErrors('delete');
    }

    public function test_last_admin_cannot_be_demoted_or_deleted(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->patch("/users/{$admin->id}", [
            'name' => $admin->name,
            'email' => $admin->email,
            'password' => '',
            'password_confirmation' => '',
            'role' => 'staff',
        ])->assertSessionHasErrors('role');

        $this->actingAs($admin)->delete("/users/{$admin->id}")
            ->assertSessionHasErrors('delete');
    }

    public function test_dashboard_shows_database_statistics_and_empty_state(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);

        Patient::create([
            'first_name' => 'Test',
            'last_name' => 'Patient',
            'birth_date' => '2000-01-01',
            'sex' => 'Female',
            'contact_number' => '09100000000',
            'address' => 'Test address',
        ]);

        $this->actingAs($staff)->get('/dashboard')
            ->assertOk()
            ->assertSee('Total Patients')
            ->assertSee('No appointments have been recorded.');
    }
}
