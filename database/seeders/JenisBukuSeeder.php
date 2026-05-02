<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class JenisBukuSeeder extends Seeder
{
    public $jenis = [
        'Pemrograman',
        'Sistem Operasi',
        'Database',
        'Jaringan Komputer',
        'Data Mining',
    ];

    public function run()
    {
        $jenis = $this->jenis;
        for($i = 0; $i < count($jenis); $i++){
            DB::table('jenis_bukus')->insert([
                [
                    'jenis_buku' => $jenis[$i],
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ],
            ]);   
        }
    }
}
