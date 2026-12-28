<?php

namespace Database\Seeders;

use App\Models\Doctor;
use Illuminate\Database\Seeder;

class DoctorSeeder extends Seeder
{
    public function run(): void
    {
        $doctors = [
            [
                'first_name' => 'Michael',
                'last_name' => 'Reyes',
                'specialization' => 'Cardiology',
                'contact_number' => '09171110001',
                'email' => 'michael.reyes@cams.test',
                'status' => 'active',
            ],
            [
                'first_name' => 'Patricia',
                'last_name' => 'Santos',
                'specialization' => 'Pediatrics',
                'contact_number' => '09171110002',
                'email' => 'patricia.santos@cams.test',
                'status' => 'active',
            ],
            [
                'first_name' => 'Daniel',
                'last_name' => 'Garcia',
                'specialization' => 'Dermatology',
                'contact_number' => '09171110003',
                'email' => 'daniel.garcia@cams.test',
                'status' => 'inactive',
            ],
            [
                'first_name' => 'Angela',
                'last_name' => 'Cruz',
                'specialization' => 'Neurology',
                'contact_number' => '09171110004',
                'email' => 'angela.cruz@cams.test',
                'status' => 'active',
            ],
            [
                'first_name' => 'Robert',
                'last_name' => 'Mendoza',
                'specialization' => 'Orthopedics',
                'contact_number' => '09171110005',
                'email' => 'robert.mendoza@cams.test',
                'status' => 'active',
            ],
            [
                'first_name' => 'Sofia',
                'last_name' => 'Torres',
                'specialization' => 'Ophthalmology',
                'contact_number' => '09171110006',
                'email' => 'sofia.torres@cams.test',
                'status' => 'inactive',
            ],
            [
                'first_name' => 'Joshua',
                'last_name' => 'Flores',
                'specialization' => 'General Medicine',
                'contact_number' => '09171110007',
                'email' => 'joshua.flores@cams.test',
                'status' => 'active',
            ],
            [
                'first_name' => 'Camille',
                'last_name' => 'Ramos',
                'specialization' => 'Psychiatry',
                'contact_number' => '09171110008',
                'email' => 'camille.ramos@cams.test',
                'status' => 'active',
            ],
            [
                'first_name' => 'Nathan',
                'last_name' => 'Aquino',
                'specialization' => 'Urology',
                'contact_number' => '09171110009',
                'email' => 'nathan.aquino@cams.test',
                'status' => 'inactive',
            ],
            [
                'first_name' => 'Isabella',
                'last_name' => 'Castillo',
                'specialization' => 'Obstetrics and Gynecology',
                'contact_number' => '09171110010',
                'email' => 'isabella.castillo@cams.test',
                'status' => 'active',
            ],
        ];

        foreach ($doctors as $doctor) {
            Doctor::updateOrCreate(
                ['email' => $doctor['email']],
                $doctor
            );
        }
    }
}
