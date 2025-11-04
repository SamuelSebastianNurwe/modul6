<?php

namespace Database\Seeders;


use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class SensorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker  = Faker::create("id_ID");
        
        for ($i = 0; $i < 100; $i++) {
            DB::table('sensor')->insert([
                'tipe' => $faker->randomElement(['TMP2346', 'TMP2666', 'TMP3513', 'TMP4231']),
                'deskripsi' => $faker->sentence,
                'lattitude' => $faker->latitude,
                'longitude' => $faker->longitude,
                'alamat' => $faker->address,
                'nilai_sensor' => $faker->numberBetween(0, 100),
                'tanggal' => $faker->date(),
                'jam' => $faker->time(),
                'is_alarm' => $faker->boolean(20), // 20% chance of being true
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
