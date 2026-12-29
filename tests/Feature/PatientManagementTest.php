<?php

namespace Tests\Feature;

use App\Models\Patient;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PatientManagementTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    private function patientData(): array
    {
        return [
            'first_name' => 'Juan',
            'last_name' => 'Dela Cruz',
            'birth_date' => '2000-05-15',
            'sex' => 'Male',
            'contact_number' => '09123456789',
            'address' => 'Cagayan de Oro City',
        ];
    }

    public function test_admin_can_register_a_patient(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->post(route('patients.store'), $this->patientData())
            ->assertRedirect(route('patients.index'));

        $this->assertDatabaseHas('patients', [
            'first_name' => 'Juan',
            'last_name' => 'Dela Cruz',
        ]);
    }

    public function test_admin_can_update_patient_information(): void
    {
        $admin = $this->admin();
        $patient = Patient::create($this->patientData());

        $this->actingAs($admin)
            ->put(route('patients.update', $patient), [
                ...$this->patientData(),
                'first_name' => 'Pedro',
            ])
            ->assertRedirect(route('patients.index'));

        $this->assertDatabaseHas('patients', [
            'id' => $patient->id,
            'first_name' => 'Pedro',
        ]);
    }

    public function test_patient_registration_rejects_future_birth_date(): void
    {
        $this->actingAs($this->admin())
            ->post(route('patients.store'), [
                ...$this->patientData(),
                'birth_date' => '2030-01-01',
            ])
            ->assertSessionHasErrors('birth_date');

        $this->assertDatabaseCount('patients', 0);
    }

    public function test_staff_cannot_delete_a_patient(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);
        $patient = Patient::create($this->patientData());

        $this->actingAs($staff)
            ->delete(route('patients.destroy', $patient))
            ->assertForbidden();

        $this->assertDatabaseHas('patients', ['id' => $patient->id]);
    }

    public function test_admin_can_delete_a_patient_without_appointments(): void
    {
        $admin = $this->admin();
        $patient = Patient::create($this->patientData());

        $this->actingAs($admin)
            ->delete(route('patients.destroy', $patient))
            ->assertRedirect(route('patients.index'));

        $this->assertDatabaseMissing('patients', ['id' => $patient->id]);
    }
}
