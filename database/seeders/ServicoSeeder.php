<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ServicoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('servico')->insert([
            [
                'id_servico' => 1,
                'nome' => 'Banho',
                'descricao' => 'Banho completo com shampoo e secagem',
                'preco' => 50.00,
                'ativo' => true,
            ],
            [
                'id_servico' => 2,
                'nome' => 'Tosa',
                'descricao' => 'Tosa higiênica ou completa',
                'preco' => 70.00,
                'ativo' => true,
            ],
            [
                'id_servico' => 3,
                'nome' => 'Consulta Veterinária',
                'descricao' => 'Consulta clínica com veterinário',
                'preco' => 120.00,
                'ativo' => true,
            ],
            [
                'id_servico' => 4,
                'nome' => 'Vacinação',
                'descricao' => 'Aplicação de vacinas obrigatórias',
                'preco' => 90.00,
                'ativo' => true,
            ],
        ]);
    }
}
