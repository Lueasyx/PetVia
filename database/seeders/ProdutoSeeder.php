<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ProdutoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $produtos = [
            // Ração para Cães
            [
                'nome' => 'Royal Canin Maxi Adult',
                'descricao' => 'Ração premium para cães de raças grandes acima de 25kg',
                'preco_venda' => 289.90,
                'categoria' => 'Cães',
                'ativo' => true,
            ],
            [
                'nome' => 'Premier Pet Formula Gatos Castrados',
                'descricao' => 'Ração para gatos castrados controle de peso',
                'preco_venda' => 159.90,
                'categoria' => 'Gatos',
                'ativo' => true,
            ],
            [
                'nome' => 'Pedigree Carne para Filhotes',
                'descricao' => 'Ração para filhotes até 12 meses, saco 10kg',
                'preco_venda' => 129.90,
                'categoria' => 'Cães',
                'ativo' => true,
            ],
            [
                'nome' => 'Whiskas Sachê Carne',
                'descricao' => 'Alimento úmido para gatos adultos, pacote com 12 unidades',
                'preco_venda' => 49.90,
                'categoria' => 'Gatos',
                'ativo' => true,
            ],
            [
                'nome' => 'GranPlus Seleção Natural Frango',
                'descricao' => 'Ração super premium sem corantes artificiais',
                'preco_venda' => 189.90,
                'categoria' => 'Cães',
                'ativo' => true,
            ],

            // Brinquedos
            [
                'nome' => 'Bolinha com Guizo',
                'descricao' => 'Brinquedo interativo com som para gatos',
                'preco_venda' => 19.90,
                'categoria' => 'Gatos',
                'ativo' => true,
            ],
            [
                'nome' => 'Osso de Nylon Resistente',
                'descricao' => 'Osso para cães de porte médio/grande',
                'preco_venda' => 34.90,
                'categoria' => 'Cães',
                'ativo' => true,
            ],
            [
                'nome' => 'Arranhador para Gatos',
                'descricao' => 'Arranhador vertical com bola e penas',
                'preco_venda' => 129.90,
                'categoria' => 'Gatos',
                'ativo' => true,
            ],
            [
                'nome' => 'Frisbee Pet Games',
                'descricao' => 'Frisbee resistente para cães',
                'preco_venda' => 29.90,
                'categoria' => 'Cães',
                'ativo' => true,
            ],
            [
                'nome' => 'Ratinho de Pelúcia',
                'descricao' => 'Brinquedo de pelúcia com som para gatos',
                'preco_venda' => 24.90,
                'categoria' => 'Gatos',
                'ativo' => true,
            ],

            // Higiene e Limpeza
            [
                'nome' => 'Shampoo Antipulgas',
                'descricao' => 'Shampoo para cães e gatos com ação antipulgas',
                'preco_venda' => 39.90,
                'categoria' => 'Higiene',
                'ativo' => true,
            ],
            [
                'nome' => 'Tapete Higiênico Absorvente',
                'descricao' => 'Pacote com 30 unidades, tamanho 60x60cm',
                'preco_venda' => 89.90,
                'categoria' => 'Higiene',
                'ativo' => true,
            ],
            [
                'nome' => 'Cortador de Unhas Professional',
                'descricao' => 'Cortador de unhas para cães e gatos com limitador',
                'preco_venda' => 45.90,
                'categoria' => 'Higiene',
                'ativo' => true,
            ],
            [
                'nome' => 'Escova para Pelos Longos',
                'descricao' => 'Escova desembaraçante para pets de pelo longo',
                'preco_venda' => 32.90,
                'categoria' => 'Higiene',
                'ativo' => true,
            ],
            [
                'nome' => 'Perfume Pet Fresh',
                'descricao' => 'Perfume neutro para pets, frasco 200ml',
                'preco_venda' => 28.90,
                'categoria' => 'Higiene',
                'ativo' => true,
            ],

            // Acessórios
            [
                'nome' => 'Coleira de Nylon com Guizo',
                'descricao' => 'Coleira ajustável para gatos com guizo',
                'preco_venda' => 22.90,
                'categoria' => 'Acessórios',
                'ativo' => true,
            ],
            [
                'nome' => 'Guia Retrátil 5 metros',
                'descricao' => 'Guia retrátil para passeio com cães',
                'preco_venda' => 69.90,
                'categoria' => 'Acessórios',
                'ativo' => true,
            ],
            [
                'nome' => 'Cama Redonda Anti-stress',
                'descricao' => 'Cama redonda para cães e gatos, tamanho M',
                'preco_venda' => 129.90,
                'categoria' => 'Acessórios',
                'ativo' => true,
            ],
            [
                'nome' => 'Comedouro Duplo Inox',
                'descricao' => 'Comedouro duplo em inox antiderrapante',
                'preco_venda' => 54.90,
                'categoria' => 'Acessórios',
                'ativo' => true,
            ],
            [
                'nome' => 'Caixa de Transporte Média',
                'descricao' => 'Caixa de transporte para pets até 10kg',
                'preco_venda' => 159.90,
                'categoria' => 'Acessórios',
                'ativo' => true,
            ],
            [
                'nome' => 'Roupinha de Inverno',
                'descricao' => 'Roupa térmica para cães pequenos',
                'preco_venda' => 45.90,
                'categoria' => 'Acessórios',
                'ativo' => true,
            ],
        ];

        // Inserir produtos com timestamps
        foreach ($produtos as $produto) {
            DB::table('produto')->insert([
                'nome' => $produto['nome'], // ✅ Mudou de 'produto' para 'nome'
                'descricao' => $produto['descricao'],
                'preco_venda' => $produto['preco_venda'],
                'categoria' => $produto['categoria'],
                'ativo' => $produto['ativo'],
            ]);
        }
    }
}
