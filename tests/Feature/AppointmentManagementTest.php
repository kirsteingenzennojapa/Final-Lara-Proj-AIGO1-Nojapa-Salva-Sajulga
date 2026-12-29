<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AppointmentManagementTest extends TestCase
{
    use RefreshDatabase;

    private function patient(): Patient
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

    private function doctor(string $status = 'active'): Doctor
    {
        return Doctor::create([
            'first_name' => 'Michael',
            'last_name' => 'Reyes',
            'specialization' => 'Cardiology',
            'contact_number' => '09123456789',
            'email' => fake()->unique()->safeEmail(),
            'status' => $status,
        ]);
    }

    private function appointmentData(Patient $patient, Doctor $doctor): array
    {
        return [
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'appointment_date' => now(config('app.timezone'))->addDays(2)->format('Y-m-d'),
            'appointment_time' => '09:00',
            'reason' => 'General medical consultation',
        ];
    }

    private function appointment(User $user, Patient $patient, Doctor $doctor, array $attributes = []): Appointment
    {
        return Appointment::create([
            ...$this->appointmentData($patient, $doctor),
            'user_id' => $user->id,
            ...$attributes,
        ]);
    }

    public function test_guest_is_redirected_and_staff_can_access_appointments(): void
    {
        $this->get(route('appointments.index'))->assertRedirect(route('login'));

        $staff = User::factory()->create(['role' => 'staff']);
        $this->actingAs($staff)
            ->get(route('appointments.index'))
            ->assertOk()
            ->assertSee('Appointment Management');
    }

    public function test_admin_can_access_appointments_and_search_by_related_names(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $patient = $this->patient();
        $doctor = $this->doctor();
        $appointment = $this->appointment($admin, $patient, $doctor);

        $this->actingAs($admin)
            ->get(route('appointments.index', [
                'search' => 'Maria Santos',
                'status' => 'pending',
                'appointment_date' => $appointment->appointment_date->format('Y-m-d'),
            ]))
            ->assertOk()
            ->assertSee('Maria Santos')
            ->assertSee('Michael Reyes');
    }

    public function test_create_edit_and_details_pages_render_appointment_data(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $patient = $this->patient();
        $doctor = $this->doctor();
        $appointment = $this->appointment($admin, $patient, $doctor);

        $this->actingAs($admin)
            ->get(route('appointments.create'))
            ->assertOk()
            ->assertSee('Schedule Appointment')
            ->assertSee('Michael Reyes');

        $this->get(route('appointments.edit', $appointment))
            ->assertOk()
            ->assertSee('Edit Appointment')
            ->assertSee('General medical consultation');

        $this->get(route('appointments.show', $appointment))
            ->assertOk()
            ->assertSee('Appointment #'.$appointment->id)
            ->assertSee('Maria Santos')
            ->assertSee($admin->name);
    }

    public function test_creation_assigns_authenticated_user_and_pending_status(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);
        $otherUser = User::factory()->create(['role' => 'admin']);
        $patient = $this->patient();
        $doctor = $this->doctor();

        $this->actingAs($staff)
            ->post(route('appointments.store'), [
                ...$this->appointmentData($patient, $doctor),
                'user_id' => $otherUser->id,
                'status' => 'completed',
            ])
            ->assertRedirect(route('appointments.index'));

        $this->assertDatabaseHas('appointments', [
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'user_id' => $staff->id,
            'status' => 'pending',
        ]);
    }

    public function test_inactive_doctors_and_past_slots_are_rejected_for_new_appointments(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $patient = $this->patient();
        $inactiveDoctor = $this->doctor('inactive');

        $this->actingAs($admin)
            ->post(route('appointments.store'), $this->appointmentData($patient, $inactiveDoctor))
            ->assertSessionHasErrors('doctor_id');

        $activeDoctor = $this->doctor();
        $this->post(route('appointments.store'), [
            ...$this->appointmentData($patient, $activeDoctor),
            'appointment_date' => now(config('app.timezone'))->subDay()->format('Y-m-d'),
        ])->assertSessionHasErrors('appointment_date');

        $this->assertDatabaseCount('appointments', 0);
    }

    public function test_invalid_patient_and_doctor_ids_are_rejected(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $patient = $this->patient();
        $doctor = $this->doctor();
        $data = $this->appointmentData($patient, $doctor);

        $this->actingAs($admin)
            ->post(route('appointments.store'), [...$data, 'patient_id' => 9999])
            ->assertSessionHasErrors('patient_id');

        $this->post(route('appointments.store'), [...$data, 'doctor_id' => 9999])
            ->assertSessionHasErrors('doctor_id');

        $this->assertDatabaseCount('appointments', 0);
    }

    public function test_past_time_today_is_rejected(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-29 15:00:00', config('app.timezone')));
        $admin = User::factory()->create(['role' => 'admin']);
        $patient = $this->patient();
        $doctor = $this->doctor();

        try {
            $this->actingAs($admin)
                ->post(route('appointments.store'), [
                    ...$this->appointmentData($patient, $doctor),
                    'appointment_date' => now(config('app.timezone'))->format('Y-m-d'),
                    'appointment_time' => '14:59',
                ])
                ->assertSessionHasErrors('appointment_date');
        } finally {
            Carbon::setTestNow();
        }

        $this->assertDatabaseCount('appointments', 0);
    }

    public function test_conflicting_slots_are_rejected_but_cancelled_slots_can_be_reused(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $patient = $this->patient();
        $doctor = $this->doctor();
        $data = $this->appointmentData($patient, $doctor);
        $existing = $this->appointment($admin, $patient, $doctor, ['status' => 'confirmed']);

        $this->actingAs($admin)
            ->post(route('appointments.store'), $data)
            ->assertSessionHasErrors('appointment_time');

        $existing->update(['status' => 'cancelled']);

        $this->post(route('appointments.store'), $data)
            ->assertRedirect(route('appointments.index'));

        $this->assertDatabaseCount('appointments', 2);
    }

    public function test_different_doctors_can_share_a_slot_and_updates_reject_other_conflicts(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $patient = $this->patient();
        $doctor = $this->doctor();
        $otherDoctor = $this->doctor();
        $appointment = $this->appointment($admin, $patient, $doctor);
        $otherPatient = Patient::create([
            'first_name' => 'David',
            'last_name' => 'Cruz',
            'birth_date' => '1998-02-10',
            'sex' => 'Male',
            'contact_number' => '09123456780',
            'address' => 'Iligan City',
        ]);
        $otherSlot = [
            ...$this->appointmentData($otherPatient, $otherDoctor),
            'appointment_date' => $appointment->appointment_date->format('Y-m-d'),
            'appointment_time' => '09:00',
        ];

        $this->actingAs($admin)
            ->post(route('appointments.store'), $otherSlot)
            ->assertRedirect(route('appointments.index'));

        $this->put(route('appointments.update', $appointment), [
            ...$otherSlot,
            'status' => 'confirmed',
        ])->assertSessionHasErrors('appointment_time');

        $this->put(route('appointments.update', $appointment), [
            ...$this->appointmentData($patient, $doctor),
            'appointment_time' => '10:00',
            'status' => 'confirmed',
        ])->assertRedirect(route('appointments.show', $appointment));

        $this->assertDatabaseHas('appointments', [
            'id' => $appointment->id,
            'appointment_time' => '10:00',
        ]);
    }

    public function test_status_transitions_are_enforced_and_original_recorder_is_preserved(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $staff = User::factory()->create(['role' => 'staff']);
        $patient = $this->patient();
        $doctor = $this->doctor();
        $appointment = $this->appointment($admin, $patient, $doctor);
        $data = [
            ...$this->appointmentData($patient, $doctor),
            'status' => 'confirmed',
            'user_id' => $staff->id,
        ];

        $this->actingAs($staff)
            ->put(route('appointments.update', $appointment), $data)
            ->assertRedirect(route('appointments.show', $appointment));

        $this->assertDatabaseHas('appointments', [
            'id' => $appointment->id,
            'user_id' => $admin->id,
            'status' => 'confirmed',
        ]);

        $this->put(route('appointments.update', $appointment), [
            ...$data,
            'status' => 'completed',
        ])->assertRedirect(route('appointments.show', $appointment));

        $this->put(route('appointments.update', $appointment), [
            ...$data,
            'status' => 'pending',
        ])->assertSessionHasErrors('status');
    }

    public function test_status_only_update_is_allowed_for_historical_appointment_with_inactive_doctor(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $patient = $this->patient();
        $doctor = $this->doctor('inactive');
        $appointment = $this->appointment($admin, $patient, $doctor, [
            'appointment_date' => now(config('app.timezone'))->subDays(2)->format('Y-m-d'),
        ]);

        $this->actingAs($admin)
            ->get(route('appointments.edit', $appointment))
            ->assertOk()
            ->assertSee('This appointment is in the past.')
            ->assertDontSee('min="');

        $this->actingAs($admin)
            ->put(route('appointments.update', $appointment), [
                ...$this->appointmentData($patient, $doctor),
                'appointment_date' => $appointment->appointment_date->format('Y-m-d'),
                'status' => 'cancelled',
            ])
            ->assertRedirect(route('appointments.show', $appointment));

        $this->assertDatabaseHas('appointments', [
            'id' => $appointment->id,
            'status' => 'cancelled',
        ]);
    }

    public function test_cancelled_appointment_cannot_be_reopened(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $patient = $this->patient();
        $doctor = $this->doctor();
        $appointment = $this->appointment($admin, $patient, $doctor);
        $data = $this->appointmentData($patient, $doctor);

        $this->actingAs($admin)
            ->put(route('appointments.update', $appointment), [...$data, 'status' => 'cancelled'])
            ->assertRedirect(route('appointments.show', $appointment));

        $this->put(route('appointments.update', $appointment), [...$data, 'status' => 'confirmed'])
            ->assertSessionHasErrors('status');
    }

    public function test_terminal_appointments_cannot_be_rescheduled_and_staff_cannot_delete(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $staff = User::factory()->create(['role' => 'staff']);
        $patient = $this->patient();
        $doctor = $this->doctor();
        $appointment = $this->appointment($admin, $patient, $doctor, ['status' => 'completed']);
        $data = [
            ...$this->appointmentData($patient, $doctor),
            'appointment_date' => now(config('app.timezone'))->addDays(3)->format('Y-m-d'),
            'status' => 'completed',
        ];

        $this->actingAs($staff)
            ->put(route('appointments.update', $appointment), $data)
            ->assertSessionHasErrors('appointment_date');

        $this->delete(route('appointments.destroy', $appointment))->assertForbidden();
        $this->assertDatabaseHas('appointments', ['id' => $appointment->id]);
    }

    public function test_admin_can_delete_appointment(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $patient = $this->patient();
        $doctor = $this->doctor();
        $appointment = $this->appointment($admin, $patient, $doctor);

        $this->actingAs($admin)
            ->delete(route('appointments.destroy', $appointment))
            ->assertRedirect(route('appointments.index'));

        $this->assertDatabaseMissing('appointments', ['id' => $appointment->id]);
    }

    public function test_appointment_seeder_creates_ten_idempotent_sample_records(): void
    {
        User::factory()->create(['role' => 'admin']);
        $this->seed(\Database\Seeders\PatientSeeder::class);
        $this->seed(\Database\Seeders\DoctorSeeder::class);

        $this->seed(\Database\Seeders\AppointmentSeeder::class);
        $this->seed(\Database\Seeders\AppointmentSeeder::class);

        $this->assertDatabaseCount('appointments', 10);
        foreach (Appointment::STATUSES as $status) {
            $this->assertDatabaseHas('appointments', ['status' => $status]);
        }
    }
}
