<?php

namespace Database\Seeders;

use App\Models\Patient;
use Illuminate\Database\Seeder;

class PatientSeeder extends Seeder
{
    public function run(): void
    {
        $patients = [
            [
                'first_name' => 'Mark',
                'last_name' => 'Dela Cruz',
                'birth_date' => '1998-03-15',
                'sex' => 'Male',
                'contact_number' => '09281110001',
                'address' => 'Cagayan de Oro City',
            ],
            [
                'first_name' => 'Nicole',
                'last_name' => 'Reyes',
                'birth_date' => '2001-07-20',
                'sex' => 'Female',
                'contact_number' => '09281110002',
                'address' => 'Cagayan de Oro City',
            ],
            [
                'first_name' => 'Adrian',
                'last_name' => 'Garcia',
                'birth_date' => '1995-11-08',
                'sex' => 'Male',
                'contact_number' => '09281110003',
                'address' => 'Iligan City',
            ],
            [
                'first_name' => 'Beatrice',
                'last_name' => 'Mendoza',
                'birth_date' => '2000-02-14',
                'sex' => 'Female',
                'contact_number' => '09281110004',
                'address' => 'Cagayan de Oro City',
            ],
            [
                'first_name' => 'Christian',
                'last_name' => 'Ramos',
                'birth_date' => '1997-09-25',
                'sex' => 'Male',
                'contact_number' => '09281110005',
                'address' => 'Manolo Fortich, Bukidnon',
            ],
            [
                'first_name' => 'Hannah',
                'last_name' => 'Torres',
                'birth_date' => '2002-05-12',
                'sex' => 'Female',
                'contact_number' => '09281110006',
                'address' => 'Cagayan de Oro City',
            ],
            [
                'first_name' => 'Gabriel',
                'last_name' => 'Flores',
                'birth_date' => '1999-12-03',
                'sex' => 'Male',
                'contact_number' => '09281110007',
                'address' => 'El Salvador City',
            ],
            [
                'first_name' => 'Samantha',
                'last_name' => 'Aquino',
                'birth_date' => '2003-04-18',
                'sex' => 'Female',
                'contact_number' => '09281110008',
                'address' => 'Cagayan de Oro City',
            ],
            [
                'first_name' => 'Patrick',
                'last_name' => 'Castillo',
                'birth_date' => '1996-08-30',
                'sex' => 'Male',
                'contact_number' => '09281110009',
                'address' => 'Iligan City',
            ],
            [
                'first_name' => 'Melissa',
                'last_name' => 'Rivera',
                'birth_date' => '2001-01-22',
                'sex' => 'Female',
                'contact_number' => '09281110010',
                'address' => 'Cagayan de Oro City',
            ],
        ];

        foreach ($patients as $patient) {
            Patient::updateOrCreate(
                [
                    'first_name' => $patient['first_name'],
                    'last_name' => $patient['last_name'],
                ],
                $patient
            );
        }
    }
}
