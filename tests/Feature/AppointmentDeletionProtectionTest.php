<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AppointmentDeletionProtectionTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    private function createPatient(): Patient
    {
        return Patient::create([
            'first_name' => 'Maria',
            'last_name' => 'Santos',
            'birth_date' => '2000-05-15',
            'sex' => 'Female',
            'contact_number' => '09123456789',
            'address' => 'Cagayan de Oro City',
        ]);
    }

    private function createDoctor(): Doctor
    {
        return Doctor::create([
            'first_name' => 'Michael',
            'last_name' => 'Reyes',
            'specialization' => 'Cardiology',
            'contact_number' => '09123456789',
            'email' => 'michael@example.test',
            'status' => 'active',
        ]);
    }

    private function createAppointment(
        Patient $patient,
        Doctor $doctor,
        User $admin
    ): Appointment {
        return Appointment::create([
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'user_id' => $admin->id,
            'appointment_date' => '2026-12-30',
            'appointment_time' => '09:00:00',
            'reason' => 'General medical consultation',
            'status' => 'pending',
        ]);
    }

    public function test_patient_with_appointment_cannot_be_deleted(): void
    {
        $admin = $this->admin();
        $patient = $this->createPatient();
        $doctor = $this->createDoctor();

        $this->createAppointment($patient, $doctor, $admin);

        $this->actingAs($admin)
            ->delete(route('patients.destroy', $patient))
            ->assertSessionHasErrors('delete');

        $this->assertDatabaseHas('patients', [
            'id' => $patient->id,
        ]);

        $this->assertDatabaseHas('appointments', [
            'patient_id' => $patient->id,
        ]);
    }

    public function test_doctor_with_appointment_cannot_be_deleted(): void
    {
        $admin = $this->admin();
        $patient = $this->createPatient();
        $doctor = $this->createDoctor();

        $this->createAppointment($patient, $doctor, $admin);

        $this->actingAs($admin)
            ->delete(route('doctors.destroy', $doctor))
            ->assertSessionHasErrors('delete');

        $this->assertDatabaseHas('doctors', [
            'id' => $doctor->id,
        ]);

        $this->assertDatabaseHas('appointments', [
            'doctor_id' => $doctor->id,
        ]);
    }
}
