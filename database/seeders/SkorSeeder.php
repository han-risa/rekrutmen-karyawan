<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Skor;

class SkorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $data = [
            ['lama_kerja' => 20, 'prestasi_kerja' => 58, 'pendidikan' => 20, 'usia' => 44, 'wawancara' => 60, 'sikap_perilaku' => 100],
            ['lama_kerja' => 80, 'prestasi_kerja' => 82, 'pendidikan' => 100, 'usia' => 78, 'wawancara' => 100, 'sikap_perilaku' => 80],
            ['lama_kerja' => 40, 'prestasi_kerja' => 79, 'pendidikan' => 20, 'usia' => 56, 'wawancara' => 100, 'sikap_perilaku' => 100],
            ['lama_kerja' => 40, 'prestasi_kerja' => 55, 'pendidikan' => 60, 'usia' => 75, 'wawancara' => 60, 'sikap_perilaku' => 60],
            ['lama_kerja' => 20, 'prestasi_kerja' => 53, 'pendidikan' => 40, 'usia' => 50, 'wawancara' => 60, 'sikap_perilaku' => 100],
            ['lama_kerja' => 40, 'prestasi_kerja' => 49, 'pendidikan' => 60, 'usia' => 78, 'wawancara' => 80, 'sikap_perilaku' => 60],
            ['lama_kerja' => 40, 'prestasi_kerja' => 54, 'pendidikan' => 60, 'usia' => 34, 'wawancara' => 60, 'sikap_perilaku' => 100],
            ['lama_kerja' => 80, 'prestasi_kerja' => 86, 'pendidikan' => 60, 'usia' => 95, 'wawancara' => 80, 'sikap_perilaku' => 80],
            ['lama_kerja' => 10, 'prestasi_kerja' => 82, 'pendidikan' => 80, 'usia' => 74, 'wawancara' => 100, 'sikap_perilaku' => 60],
            ['lama_kerja' => 40, 'prestasi_kerja' => 43, 'pendidikan' => 40, 'usia' => 74, 'wawancara' => 80, 'sikap_perilaku' => 80],
            ['lama_kerja' => 20, 'prestasi_kerja' => 75, 'pendidikan' => 40, 'usia' => 70, 'wawancara' => 60, 'sikap_perilaku' => 100],
            ['lama_kerja' => 60, 'prestasi_kerja' => 61, 'pendidikan' => 60, 'usia' => 88, 'wawancara' => 80, 'sikap_perilaku' => 100],
            ['lama_kerja' => 40, 'prestasi_kerja' => 51, 'pendidikan' => 40, 'usia' => 54, 'wawancara' => 80, 'sikap_perilaku' => 100],
            ['lama_kerja' => 80, 'prestasi_kerja' => 20, 'pendidikan' => 60, 'usia' => 81, 'wawancara' => 80, 'sikap_perilaku' => 100],
            ['lama_kerja' => 60, 'prestasi_kerja' => 23, 'pendidikan' => 80, 'usia' => 34, 'wawancara' => 80, 'sikap_perilaku' => 100],
            ['lama_kerja' => 40, 'prestasi_kerja' => 52, 'pendidikan' => 60, 'usia' => 50, 'wawancara' => 60, 'sikap_perilaku' => 100],
            ['lama_kerja' => 40, 'prestasi_kerja' => 59, 'pendidikan' => 40, 'usia' => 25, 'wawancara' => 60, 'sikap_perilaku' => 60],
            ['lama_kerja' => 40, 'prestasi_kerja' => 78, 'pendidikan' => 40, 'usia' => 52, 'wawancara' => 100, 'sikap_perilaku' => 100],
            ['lama_kerja' => 60, 'prestasi_kerja' => 80, 'pendidikan' => 80, 'usia' => 59, 'wawancara' => 60, 'sikap_perilaku' => 100],
            ['lama_kerja' => 40, 'prestasi_kerja' => 65, 'pendidikan' => 60, 'usia' => 66, 'wawancara' => 80, 'sikap_perilaku' => 80],
        ];

        foreach ($data as $index => $skorData) {
            Skor::create(array_merge($skorData, [
                'kandidat_id' => $index + 1, // Assign kandidat_id dari 1 sampai 20
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}
