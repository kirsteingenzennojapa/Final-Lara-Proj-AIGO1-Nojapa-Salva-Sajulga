<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $adminPassword = env('CAMS_ADMIN_PASSWORD');
        $staffPassword = env('CAMS_STAFF_PASSWORD');

        if (! $adminPassword || ! $staffPassword) {
            throw new \RuntimeException('Set CAMS_ADMIN_PASSWORD and CAMS_STAFF_PASSWORD in your local environment before seeding.');
        }

        User::updateOrCreate(
            ['email' => 'admin@cams.test'],
            [
                'name' => 'CAMS Administrator',
                'password' => Hash::make($adminPassword),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'staff@cams.test'],
            [
                'name' => 'CAMS Staff',
                'password' => Hash::make($staffPassword),
                'role' => 'staff',
            ]
        );

        $this->call([
            PatientSeeder::class,
            DoctorSeeder::class,
            AppointmentSeeder::class,
        ]);
    }
}
