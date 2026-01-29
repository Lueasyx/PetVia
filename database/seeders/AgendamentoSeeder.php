<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AgendamentoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('agendamentos')->insert([
            [
                'tutor_id' => 1,
                'pet_id' => 1,
                'servico_id' => 1,
                'data' => '2025-02-01',
                'hora' => '09:00',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'tutor_id' => 1,
                'pet_id' => 2,
                'servico_id' => 2,
                'data' => '2025-02-01',
                'hora' => '10:30',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'tutor_id' => 2,
                'pet_id' => 3,
                'servico_id' => 3,
                'data' => '2025-02-02',
                'hora' => '14:00',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'tutor_id' => 3,
                'pet_id' => 5,
                'servico_id' => 4,
                'data' => '2025-02-03',
                'hora' => '16:00',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
