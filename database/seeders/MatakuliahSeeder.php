<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class MatakuliahSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        for ($i = 0; $i < 10; $i++) {
            DB::table('matakuliah')->insert([
                'kode_matakuliah' => strtoupper($faker->bothify('MK###??')), // 8 char
                'nama_matakuliah' => $faker->words(2, true),
                'sks' => $faker->numberBetween(2, 4),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}