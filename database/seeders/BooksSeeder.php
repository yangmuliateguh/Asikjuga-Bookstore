<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;
use Carbon\Carbon;

class BooksSeeder extends Seeder
{
    public function run()
    {
        $class = new JenisBukuSeeder();
        $jenis = $class->jenis;
        $faker = Faker::create('id_ID');
        
        for($i = 0; $i < 20; $i++){
            DB::table('books')->insert([
                [
                    'jenis_id' => $faker->numberBetween(1, count($jenis)),
                    'title' => $faker->sentence(3),
                    'writer' => $faker->name,
                    'summary' => $faker->sentence(300),
                    'price' => $faker->numberBetween(100,999)*1000,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ],
            ]);
        }
    }
}
