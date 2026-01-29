<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class tutorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tutores = [];

        for ($i = 1; $i <= 15; $i++) {
            $tutores[] = [
                'nome' => "Tutor {$i}",
                'telefone' => '1199'.rand(1000000, 9999999),
                'data_cadastro' => now(),
            ];
        }

        DB::table('tutor')->insert($tutores);
    }
}
