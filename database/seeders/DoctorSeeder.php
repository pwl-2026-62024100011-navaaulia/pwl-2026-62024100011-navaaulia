<?php

namespace Database\Seeders;

use App\Models\Doctor;
use App\Models\Poli;
use Illuminate\Database\Seeder;

class DoctorSeeder extends Seeder
{
    public function run(): void
    {
        $poliIds = Poli::pluck('id', 'name');

        $doctors = [
            [
                'doctor_code'    => 'D001',
                'name'           => 'dr. Ahmad Fauzan',
                'specialization' => 'Dokter Umum',
                'phone'          => '081234567801',
                'poli_id'        => $poliIds['Poli Umum dan Keluarga'] ?? null,
                'is_active'      => true,
            ],
            [
                'doctor_code'    => 'D002',
                'name'           => 'dr. Siti Aminah',
                'specialization' => 'Penyakit Dalam',
                'phone'          => '081234567802',
                'poli_id'        => $poliIds['Poli Penyakit Dalam'] ?? null,
                'is_active'      => true,
            ],
            [
                'doctor_code'    => 'D003',
                'name'           => 'dr. Budi Santoso',
                'specialization' => 'Anak',
                'phone'          => '081234567803',
                'poli_id'        => $poliIds['Poli Anak'] ?? null,
                'is_active'      => true,
            ],
            [
                'doctor_code'    => 'D004',
                'name'           => 'dr. Rina Wulandari',
                'specialization' => 'Kandungan',
                'phone'          => '081234567804',
                'poli_id'        => $poliIds['Poli Umum dan Keluarga'] ?? null,
                'is_active'      => true,
            ],
            [
                'doctor_code'    => 'D005',
                'name'           => 'dr. Dedi Kurniawan',
                'specialization' => 'Bedah',
                'phone'          => '081234567805',
                'poli_id'        => $poliIds['Poli Umum dan Keluarga'] ?? null,
                'is_active'      => false,
            ],
            [
                'doctor_code'    => 'D006',
                'name'           => 'dr. Lina Permata',
                'specialization' => 'Mata',
                'phone'          => '081234567806',
                'poli_id'        => $poliIds['Poli Mata'] ?? null,
                'is_active'      => true,
            ],
            [
                'doctor_code'    => 'D007',
                'name'           => 'dr. Eko Prasetyo',
                'specialization' => 'Gigi',
                'phone'          => null,
                'poli_id'        => $poliIds['Poli Gigi'] ?? null,
                'is_active'      => true,
            ],
            [
                'doctor_code'    => 'D008',
                'name'           => 'dr. Maya Sari',
                'specialization' => 'Kulit',
                'phone'          => null,
                'poli_id'        => $poliIds['Poli Umum dan Keluarga'] ?? null,
                'is_active'      => false,
            ],
        ];

        foreach ($doctors as $doctor) {
            Doctor::updateOrCreate(
                ['doctor_code' => $doctor['doctor_code']],
                $doctor
            );
        }
    }
}