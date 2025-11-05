<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class HasilKlarifikasiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $hasil_klarifikasi = [
            'Fakta',
            'Disinformasi',
            'Opini',
            'Klarifikasi',
        ];

        foreach ($hasil_klarifikasi as $nama) {
            \DB::table('m_hasil_klarifikasis')->insert([
                'nama_hasil_klarifikasi' => $nama,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
