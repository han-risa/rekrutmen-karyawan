<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kandidat;
use App\Models\Skor;
use Faker\Factory as Faker;

class KandidatSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create('id_ID'); // Gunakan locale Indonesia untuk data lebih relevan

        for ($i = 0; $i < 20; $i++) {
            // Buat kandidat menggunakan model
            $kandidat = Kandidat::create([
                'nama' => $faker->name,
                'jenisKelamin' => $faker->randomElement(['Laki-laki', 'Perempuan']),
                'alamat' => $faker->address,
                'noHp' => $faker->phoneNumber,
                'email' => $faker->unique()->safeEmail,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
