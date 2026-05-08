<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class KrsSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        $npms = DB::table('mahasiswa')->pluck('npm')->toArray();
        $matkuls = DB::table('matakuliah')->pluck('kode_matakuliah')->toArray();

        for ($i = 0; $i < 30; $i++) {
            DB::table('krs')->insert([
                'npm' => $faker->randomElement($npms),
                'kode_matakuliah' => $faker->randomElement($matkuls),
                'semester' => $faker->numberBetween(1,9),
                'tahun_akademik' => $faker->year(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}