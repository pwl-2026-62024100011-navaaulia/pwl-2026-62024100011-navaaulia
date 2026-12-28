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
                'medical_record_number' => 'RM-0001',
                'name'                  => 'Nadia Kusuma',
                'birth_date'            => '1998-05-14',
            ],
            [
                'medical_record_number' => 'RM-0002',
                'name'                  => 'Dimas Saputra',
                'birth_date'            => '1995-11-22',
            ],
            [
                'medical_record_number' => 'RM-0003',
                'name'                  => 'Ayu Lestari',
                'birth_date'            => '2001-03-08',
            ],
            [
                'medical_record_number' => 'RM-0004',
                'name'                  => 'Hendra Wijaya',
                'birth_date'            => '1989-07-19',
            ],
            [
                'medical_record_number' => 'RM-0005',
                'name'                  => 'Nurul Hidayah',
                'birth_date'            => '1993-12-02',
            ],
        ];

        foreach ($patients as $patient) {
            Patient::updateOrCreate(
                ['medical_record_number' => $patient['medical_record_number']],
                $patient
            );
        }
    }
}