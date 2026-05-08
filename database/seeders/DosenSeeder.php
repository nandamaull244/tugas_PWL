<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class DosenSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        for ($i = 0; $i < 10; $i++) {
            DB::table('dosen')->insert([
                'nidn' => $faker->unique()->numerify('##########'), // 10 digit
                'nama' => $faker->name,
                'email' =>$faker->email,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}