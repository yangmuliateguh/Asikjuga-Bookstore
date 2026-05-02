<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class IdentitySeeder extends Seeder
{
    public $identitas = [
        'Pemrograman Web',
        'Pemrograman Mobile',
        'Pemrograman Desktop',
        'Pemrograman API',
        'Pemrograman Hybrid',
    ];

    public function run()
    {
        $identitas = $this->identitas;
        for($i = 0; $i < count($identitas); $i++){
            DB::table('identities')->insert([
                [
                    'identitas_buku' => $identitas[$i],
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ],
            ]);   
        }
    }
}
