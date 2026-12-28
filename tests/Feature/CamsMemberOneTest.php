<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CamsMemberOneTest extends TestCase
{
    use RefreshDatabase;

    public function test_feature_tests_use_an_isolated_sqlite_database(): void
    {
        $this->assertSame('testing', app()->environment());
        $this->assertSame('sqlite', config('database.default'));
        $this->assertSame(':memory:', config('database.connections.sqlite.database'));
    }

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
            'email' => 'newstaff@cams.test',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'role' => 'admin',
        ]);

        $this->assertDatabaseHas('users', [
            'email' => 'newstaff@cams.test',
            'role' => 'staff',
        ]);
    }

    public function test_staff_cannot_access_user_management(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);

        $this->actingAs($staff)->get('/users')->assertForbidden();
    }

    public function test_staff_cannot_create_users(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);

        $this->actingAs($staff)->post('/users', [
            'name' => 'Unauthorized Admin',
            'email' => 'unauthorized@cams.test',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'role' => 'admin',
        ])->assertForbidden();

        $this->assertDatabaseMissing('users', ['email' => 'unauthorized@cams.test']);
        $this->assertSame(1, User::count());
    }

    public function test_staff_cannot_update_users_with_put_or_patch(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);
        $target = User::factory()->create([
            'name' => 'Target Staff',
            'email' => 'target@cams.test',
            'role' => 'staff',
        ]);

        $payload = [
            'name' => 'Unauthorized Change',
            'email' => 'changed@cams.test',
            'password' => '',
            'password_confirmation' => '',
            'role' => 'admin',
        ];

        $this->actingAs($staff)->put("/users/{$target->id}", $payload)->assertForbidden();
        $this->assertDatabaseHas('users', [
            'id' => $target->id,
            'name' => 'Target Staff',
            'email' => 'target@cams.test',
            'role' => 'staff',
        ]);

        $this->actingAs($staff)->patch("/users/{$target->id}", $payload)->assertForbidden();
        $this->assertDatabaseHas('users', [
            'id' => $target->id,
            'name' => 'Target Staff',
            'email' => 'target@cams.test',
            'role' => 'staff',
        ]);
    }

    public function test_staff_cannot_delete_users(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);
        $target = User::factory()->create(['email' => 'protected@cams.test']);

        $this->actingAs($staff)->delete("/users/{$target->id}")->assertForbidden();

        $this->assertDatabaseHas('users', [
            'id' => $target->id,
            'email' => 'protected@cams.test',
        ]);
        $this->assertSame(2, User::count());
    }

    public function test_staff_cannot_promote_themselves_through_profile_updates(): void
    {
        $staff = User::factory()->create(['role' => 'staff', 'email' => 'rolechange@cams.test']);

        $this->actingAs($staff)->patch('/profile', [
            'name' => 'Updated Staff',
            'email' => $staff->email,
            'role' => 'admin',
        ])->assertRedirect('/profile');

        $this->assertDatabaseHas('users', [
            'id' => $staff->id,
            'name' => 'Updated Staff',
            'role' => 'staff',
        ]);
    }

    public function test_admin_can_create_and_update_users(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'email' => 'admin-crud@cams.test']);

        $this->actingAs($admin)->post('/users', [
            'name' => 'Created Staff',
            'email' => 'created@cams.test',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'role' => 'staff',
        ])->assertRedirect('/users');

        $created = User::where('email', 'created@cams.test')->firstOrFail();

        $this->actingAs($admin)->patch("/users/{$created->id}", [
            'name' => 'Updated Staff',
            'email' => 'updated@cams.test',
            'password' => '',
            'password_confirmation' => '',
            'role' => 'staff',
        ])->assertRedirect('/users');

        $this->assertSame('Updated Staff', $created->fresh()->name);
    }

    public function test_admin_user_management_rejects_non_cams_email_addresses(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'email' => 'admin-domain@cams.test']);

        $this->actingAs($admin)->post('/users', [
            'name' => 'Gmail Account',
            'email' => 'gmail-account@gmail.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'role' => 'staff',
        ])->assertSessionHasErrors('email');

        $this->assertDatabaseMissing('users', ['email' => 'gmail-account@gmail.com']);

        $target = User::factory()->create([
            'name' => 'Existing Staff',
            'email' => 'existing-staff@cams.test',
            'role' => 'staff',
        ]);

        $this->actingAs($admin)->patch("/users/{$target->id}", [
            'name' => 'Changed Staff',
            'email' => 'changed@gmail.com',
            'password' => '',
            'password_confirmation' => '',
            'role' => 'staff',
        ])->assertSessionHasErrors('email');

        $this->assertDatabaseHas('users', [
            'id' => $target->id,
            'name' => 'Existing Staff',
            'email' => 'existing-staff@cams.test',
            'role' => 'staff',
        ]);
    }

    public function test_admin_can_list_and_delete_an_unreferenced_user(): void
    {
        $admin = User::factory()->create(['name' => 'System Admin', 'role' => 'admin']);
        $staff = User::factory()->create(['name' => 'Clinic Staff', 'role' => 'staff']);

        $this->actingAs($admin)->get('/users')
            ->assertOk()
            ->assertSee('System Admin')
            ->assertSee('Clinic Staff')
            ->assertSee('All roles');

        $this->actingAs($admin)->delete("/users/{$staff->id}")
            ->assertRedirect('/users');

        $this->assertDatabaseMissing('users', ['id' => $staff->id]);
    }

    public function test_admin_cannot_delete_self(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'email' => 'last-admin@cams.test']);

        $this->actingAs($admin)->delete("/users/{$admin->id}")
            ->assertSessionHasErrors('delete');

        $this->assertDatabaseHas('users', [
            'id' => $admin->id,
            'role' => 'admin',
        ]);
    }

    public function test_last_admin_cannot_be_demoted_or_deleted(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'email' => 'last-admin@cams.test']);

        $this->actingAs($admin)->patch("/users/{$admin->id}", [
            'name' => $admin->name,
            'email' => $admin->email,
            'password' => '',
            'password_confirmation' => '',
            'role' => 'staff',
        ])->assertSessionHasErrors('role');
        $this->assertDatabaseHas('users', [
            'id' => $admin->id,
            'role' => 'admin',
        ]);

        $this->actingAs($admin)->delete("/users/{$admin->id}")
            ->assertSessionHasErrors('delete');
        $this->assertDatabaseHas('users', [
            'id' => $admin->id,
            'role' => 'admin',
        ]);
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
            ->assertSee('No appointments yet')
            ->assertSee('CAMS')
            ->assertSee('My Profile')
            ->assertSee('Patients')
            ->assertDontSee('User Management');
    }

    public function test_dashboard_uses_actual_appointment_status_counts(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);
        $patient = Patient::create([
            'first_name' => 'Jamie',
            'last_name' => 'Rivera',
            'birth_date' => '1990-04-12',
            'sex' => 'Female',
            'contact_number' => '09123456789',
            'address' => 'Sample address',
        ]);
        $doctor = Doctor::create([
            'first_name' => 'Alex',
            'last_name' => 'Santos',
            'specialization' => 'General Medicine',
            'contact_number' => '09123456780',
            'email' => 'doctor@example.test',
            'status' => 'active',
        ]);
        Appointment::create([
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'user_id' => $staff->id,
            'appointment_date' => Carbon::now('Asia/Manila')->toDateString(),
            'appointment_time' => '09:30:00',
            'reason' => 'Routine checkup',
            'status' => 'pending',
        ]);

        $this->actingAs($staff)->get('/dashboard')
            ->assertOk()
            ->assertSee('Jamie Rivera')
            ->assertSee('Alex Santos')
            ->assertSee('Pending')
            ->assertSee('"pending":1', false);
    }
}
