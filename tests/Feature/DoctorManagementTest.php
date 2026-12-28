<?php

namespace Tests\Feature;

use App\Models\Doctor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DoctorManagementTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    private function doctorData(): array
    {
        return [
            'first_name' => 'Michael',
            'last_name' => 'Reyes',
            'specialization' => 'Cardiology',
            'contact_number' => '09123456789',
            'email' => 'michael@example.test',
            'status' => 'active',
        ];
    }

    public function test_admin_can_register_a_doctor(): void
    {
        $this->actingAs($this->admin())
            ->post(route('doctors.store'), $this->doctorData())
            ->assertRedirect(route('doctors.index'));

        $this->assertDatabaseHas('doctors', [
            'first_name' => 'Michael',
            'last_name' => 'Reyes',
            'email' => 'michael@example.test',
        ]);
    }

    public function test_admin_can_update_doctor_information(): void
    {
        $admin = $this->admin();
        $doctor = Doctor::create($this->doctorData());

        $this->actingAs($admin)
            ->put(route('doctors.update', $doctor), [
                ...$this->doctorData(),
                'first_name' => 'Daniel',
                'status' => 'inactive',
            ])
            ->assertRedirect(route('doctors.index'));

        $this->assertDatabaseHas('doctors', [
            'id' => $doctor->id,
            'first_name' => 'Daniel',
            'status' => 'inactive',
        ]);
    }

    public function test_doctor_registration_rejects_duplicate_email(): void
    {
        $this->actingAs($this->admin());

        Doctor::create($this->doctorData());

        $this->post(route('doctors.store'), [
            ...$this->doctorData(),
            'first_name' => 'Another',
        ])->assertSessionHasErrors('email');

        $this->assertDatabaseCount('doctors', 1);
    }

    public function test_staff_cannot_delete_a_doctor(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);
        $doctor = Doctor::create($this->doctorData());

        $this->actingAs($staff)
            ->delete(route('doctors.destroy', $doctor))
            ->assertForbidden();

        $this->assertDatabaseHas('doctors', ['id' => $doctor->id]);
    }

    public function test_admin_can_delete_a_doctor_without_appointments(): void
    {
        $admin = $this->admin();
        $doctor = Doctor::create($this->doctorData());

        $this->actingAs($admin)
            ->delete(route('doctors.destroy', $doctor))
            ->assertRedirect(route('doctors.index'));

        $this->assertDatabaseMissing('doctors', ['id' => $doctor->id]);
    }
}
