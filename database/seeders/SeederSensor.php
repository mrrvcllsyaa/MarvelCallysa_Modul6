<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class SeederSensor extends seeder
{

    public function run(): void 

      {  $faker = Faker :: create('id_ID');

        for ($i = 0; $i < 100; $i++) {
            DB::table('sensorp')->insert([
                'tipe' => $faker->randomElement(['TMP2346','TMP3542','TMP2233','TMP2235']),
                'deskripsi' => $faker->sentence(),
                'latitude' => $faker->randomFloat(6, -90, 90),
                'longtitude' => $faker->randomFloat(6, -180, 180),
                'alamat' => $faker->address(),
                'nilai' => $faker->numberBetween(30, 100),
                'tanggal' => $faker->date(),
                'jam' => $faker->time('H:i:s'),
                'is_alarm' => $faker->boolean(), // bisa true/false
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
