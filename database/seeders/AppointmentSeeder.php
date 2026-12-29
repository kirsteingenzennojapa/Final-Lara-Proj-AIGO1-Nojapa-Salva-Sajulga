<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class AppointmentSeeder extends Seeder
{
    public function run(): void
    {
        $patients = Patient::query()->orderBy('id')->get();
        $doctors = Doctor::query()->where('status', 'active')->orderBy('id')->get();
        $user = User::query()->where('role', 'admin')->orderBy('id')->first()
            ?? User::query()->orderBy('id')->first();

        if ($patients->isEmpty() || $doctors->isEmpty() || ! $user) {
            throw new RuntimeException('Seed users, patients, and active doctors before seeding appointments.');
        }

        $samples = [
            ['completed', -1, 'Annual wellness checkup'],
            ['completed', -2, 'Follow-up consultation'],
            ['completed', -3, 'Blood pressure review'],
            ['confirmed', 1, 'Pediatric health consultation'],
            ['confirmed', 2, 'Dermatology follow-up'],
            ['pending', 3, 'General medical consultation'],
            ['pending', 4, 'Vision assessment'],
            ['cancelled', 5, 'Orthopedic consultation'],
            ['pending', 6, 'Preventive care visit'],
            ['cancelled', 7, 'Neurology consultation'],
        ];
        $times = ['09:00:00', '10:00:00', '11:00:00', '13:00:00', '14:00:00', '15:00:00'];

        DB::transaction(function () use ($samples, $patients, $doctors, $user, $times) {
            foreach ($samples as $index => [$status, $dayOffset, $reason]) {
                $sampleReason = sprintf('Demo: %s (sample %02d)', $reason, $index + 1);

                if (Appointment::query()->where('reason', $sampleReason)->exists()) {
                    continue;
                }

                $date = now(config('app.timezone'))->startOfDay()->addDays($dayOffset);
                $created = false;

                for ($attempt = 0; $attempt < 60; $attempt++) {
                    $doctor = $doctors[($index + $attempt) % $doctors->count()];
                    $appointmentDate = $date->copy()->addDays(intdiv($attempt, $doctors->count()));
                    $time = $times[($index + $attempt) % count($times)];

                    $conflict = Appointment::query()
                        ->where('doctor_id', $doctor->id)
                        ->whereDate('appointment_date', $appointmentDate->toDateString())
                        ->where('appointment_time', $time)
                        ->exists();

                    if ($conflict) {
                        continue;
                    }

                    Appointment::create([
                        'patient_id' => $patients[$index % $patients->count()]->id,
                        'doctor_id' => $doctor->id,
                        'user_id' => $user->id,
                        'appointment_date' => $appointmentDate->toDateString(),
                        'appointment_time' => $time,
                        'reason' => $sampleReason,
                        'status' => $status,
                    ]);
                    $created = true;
                    break;
                }

                if (! $created) {
                    throw new RuntimeException('Unable to find an available appointment slot for demo data.');
                }
            }
        });
    }
}
