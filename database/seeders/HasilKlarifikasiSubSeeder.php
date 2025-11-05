<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class HasilKlarifikasiSubSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sub_hasil_klarifikasi = [
            [1, 'Fakta'],
            [2, 'Konten Buatan (Fabricated Content)'],
            [2, 'Konten Manipulasi (Manipulated Content)'],
            [2, 'Konten Tiruan/ Tipuan (Imposter Content)'],
            [2, 'Konteks yang Salah (False Context)'],
            [2, 'Konten/Informasi Sesat (Misleading Content)'],
            [2, 'Informasi Tidak Berhubungan (False Connection)'],
            [2, 'Sindiran/ Parodi (Satire or Parody)'],
            [3, 'Opini'],
            [4, 'Klarifikasi'],
        ];

        foreach ($sub_hasil_klarifikasi as $sub) {
            \DB::table('m_hasil_klarifikasi_subs')->insert([
                'm_hasil_klarifikasi_id' => $sub[0],
                'nama_hasil_klarifikasi_sub' => $sub[1],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
