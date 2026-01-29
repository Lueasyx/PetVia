<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class petSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pets = [
            ['Rex', 'Cachorro', 'Labrador', 'M', '2020-01-10', 1],
            ['Mel', 'Cachorro', 'Poodle', 'F', '2021-03-15', 1],
            ['Thor', 'Cachorro', 'Bulldog', 'M', '2019-06-20', 2],
            ['Luna', 'Gato', 'Siamês', 'F', '2022-02-11', 2],
            ['Bob', 'Cachorro', 'Vira-lata', 'M', '2018-09-01', 3],
            ['Mingau', 'Gato', 'Persa', 'M', '2020-12-25', 3],
            ['Nina', 'Cachorro', 'Shih Tzu', 'F', '2021-04-07', 4],
            ['Max', 'Cachorro', 'Pastor Alemão', 'M', '2017-11-30', 5],
            ['Bella', 'Gato', 'Maine Coon', 'F', '2019-08-19', 6],
            ['Rocky', 'Cachorro', 'Boxer', 'M', '2020-05-03', 7],
            ['Kiara', 'Cachorro', 'Golden Retriever', 'F', '2021-06-14', 7],
            ['Simba', 'Gato', 'Bengal', 'M', '2018-01-09', 8],
            ['Lola', 'Cachorro', 'Pinscher', 'F', '2022-07-21', 9],
            ['Toby', 'Cachorro', 'Beagle', 'M', '2019-10-18', 10],
            ['Amora', 'Gato', 'Angorá', 'F', '2020-02-02', 11],
            ['Fred', 'Cachorro', 'Dachshund', 'M', '2017-04-16', 12],
            ['Pandora', 'Gato', 'SRD', 'F', '2021-09-29', 13],
            ['Zeus', 'Cachorro', 'Rottweiler', 'M', '2018-12-05', 14],
            ['Maya', 'Cachorro', 'Border Collie', 'F', '2020-08-08', 15],
            ['Oliver', 'Gato', 'SRD', 'M', '2022-01-01', 1],
        ];

        DB::table('pet')->insert(
            array_map(fn ($p) => [
                'nome' => $p[0],
                'especie' => $p[1],
                'raca' => $p[2],
                'sexo' => $p[3],
                'data_nascimento' => $p[4],
                'id_tutor' => $p[5],
            ], $pets)
        );
    }
}
