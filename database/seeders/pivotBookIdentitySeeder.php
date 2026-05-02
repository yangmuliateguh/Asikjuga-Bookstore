<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class pivotBookIdentitySeeder extends Seeder
{
    public function run()
    {
        $class = new IdentitySeeder();
        $identitas = $class->identitas;
        $faker = Faker::create('id_ID');

        for($i = 0; $i < 20; $i++){
            DB::table('book_identity')->insert([
                [
                    'book_id' => $faker->numberBetween(1, 20),
                    'identity_id' => $faker->numberBetween(1, count($identitas)),
                ],
            ]);
        }
    }
}
