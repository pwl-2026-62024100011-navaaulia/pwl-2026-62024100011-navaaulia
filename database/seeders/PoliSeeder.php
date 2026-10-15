<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Poli;

class PoliSeeder extends Seeder
{
    public function run(): void
    {
        $polis = [
            [
                'code' => 'POL001',
                'name' => 'Poli Umum dan Keluarga',
                'description' => 'Pelayanan kesehatan umum',
                'is_active' => true,
            ],
            [
                'code' => 'POL002',
                'name' => 'Poli Gigi',
                'description' => 'Pemeriksaan dan perawatan gigi',
                'is_active' => true,
            ],
            [
                'code' => 'POL003',
                'name' => 'Poli Anak',
                'description' => 'Pelayanan kesehatan anak',
                'is_active' => true,
            ],
            [
                'code' => 'POL004',
                'name' => 'Poli Mata',
                'description' => 'Pemeriksaan kesehatan mata',
                'is_active' => true,
            ],
            [
                'code' => 'POL005',
                'name' => 'Poli Penyakit Dalam',
                'description' => 'Pelayanan penyakit dalam',
                'is_active' => true,
            ],
        ];

        foreach ($polis as $poli) {
            Poli::updateOrCreate(
                ['code' => $poli['code']],
                $poli
            );
        }
    }
}
