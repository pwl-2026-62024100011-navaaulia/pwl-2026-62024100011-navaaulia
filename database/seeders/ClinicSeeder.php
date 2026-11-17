<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Poli;
use App\Models\Doctor;
use App\Models\Patient;

class ClinicSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Masukkan Data Poli
        $poli1 = Poli::create(['code' => 'POL001', 'name' => 'Poli Umum dan Keluarga', 'description' => 'Pelayanan kesehatan umum', 'is_active' => true]);
        $poli2 = Poli::create(['code' => 'POL002', 'name' => 'Poli Gigi', 'description' => 'Pemeriksaan dan perawatan gigi', 'is_active' => true]);
        $poli3 = Poli::create(['code' => 'POL003', 'name' => 'Poli Anak', 'description' => 'Pelayanan kesehatan anak', 'is_active' => true]);
        $poli4 = Poli::create(['code' => 'POL004', 'name' => 'Poli Mata', 'description' => 'Pemeriksaan kesehatan mata', 'is_active' => true]);
        $poli5 = Poli::create(['code' => 'POL005', 'name' => 'Poli Penyakit Dalam', 'description' => 'Pelayanan penyakit dalam', 'is_active' => true]);

        // 2. Masukkan Data Dokter (Menyesuaikan poli_id masing-masing)
        Doctor::create(['doctor_code' => 'D001', 'name' => 'dr. Ahmad Fauzan', 'specialization' => 'Dokter Umum', 'poli_id' => $poli1->id, 'phone' => '081234567801', 'is_active' => true]);
        Doctor::create(['doctor_code' => 'D003', 'name' => 'dr. Budi Santoso', 'specialization' => 'Anak', 'poli_id' => $poli3->id, 'phone' => '081234567803', 'is_active' => true]);
        Doctor::create(['doctor_code' => 'D005', 'name' => 'dr. Dedi Kurniawan', 'specialization' => 'Bedah', 'poli_id' => $poli5->id, 'phone' => '081234567805', 'is_active' => false]);
        Doctor::create(['doctor_code' => 'D007', 'name' => 'dr. Eko Prasetyo', 'specialization' => 'Gigi', 'poli_id' => $poli2->id, 'phone' => '-', 'is_active' => true]);
        Doctor::create(['doctor_code' => 'D006', 'name' => 'dr. Lina Permata', 'specialization' => 'Mata', 'poli_id' => $poli4->id, 'phone' => '081234567806', 'is_active' => true]);
        Doctor::create(['doctor_code' => 'D008', 'name' => 'dr. Maya Sari', 'specialization' => 'Kulit', 'poli_id' => null, 'phone' => '-', 'is_active' => false]);
        Doctor::create(['doctor_code' => 'D004', 'name' => 'dr. Rina Wulandari', 'specialization' => 'Kandungan', 'poli_id' => null, 'phone' => '081234567804', 'is_active' => true]);
        Doctor::create(['doctor_code' => 'D002', 'name' => 'dr. Siti Aminah', 'specialization' => 'Penyakit Dalam', 'poli_id' => $poli5->id, 'phone' => '081234567802', 'is_active' => true]);
        Doctor::create(['doctor_code' => 'D0012', 'name' => 'Ravi', 'specialization' => 'Dokter Umum', 'poli_id' => $poli1->id, 'phone' => '0809090909', 'is_active' => true]);

        // 3. Masukkan Data Pasien
        Patient::create([
            'patient_code' => 'RM001',
            'name' => 'Sebastian',
            'gender' => 'L',
            'birth_date' => '2002-02-02',
            'address' => 'kudus',
            'phone' => '081234567890'
        ]);
    }
}