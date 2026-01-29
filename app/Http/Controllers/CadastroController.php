<?php

namespace App\Http\Controllers;

use App\Models\Pet;
use App\Models\Produto;
use App\Models\Tutor;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CadastroController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $pageTutor = $request->input('page_tutor', 1);
        $pagePet = $request->input('page_pet', 1);
        $pageProduto = $request->input('page_produto', 1);

        $tutores = Tutor::orderBy('nome')
            ->paginate(7, ['*'], 'page_tutor', $pageTutor)
            ->through(fn ($t) => [
                'id' => $t->id_tutor,
                'nome' => $t->nome,
                'telefone' => $t->telefone,
            ]);

        $todosTutores = Tutor::orderBy('nome')
            ->get()
            ->map(fn ($t) => [
                'id' => $t->id_tutor,
                'nome' => $t->nome,
                'telefone' => $t->telefone,
            ]);

        $pets = Pet::with('tutor')
            ->orderBy('nome')
            ->paginate(7, ['*'], 'page_pet', $pagePet)
            ->through(fn ($p) => [
                'id_pet' => $p->id_pet,
                'nome' => $p->nome,
                'especie' => $p->especie,
                'raca' => $p->raca,
                'sexo' => match ($p->sexo) {
                    'F' => 'Fêmea',
                    'M' => 'Macho',
                },
                'data_nascimento' => $p->data_nascimento,
                'nome_tutor' => $p->tutor->nome,
                'tutor_id' => $p->tutor->id_tutor,
            ]);

        $produtos = Produto::orderBy('id_produto')
            ->paginate(7, ['*'], 'page_produto', $pageProduto)
            ->through(fn ($pd) => [
                'id_produto' => $pd->id_produto,
                'nome' => $pd->nome,
                'descricao' => $pd->descricao,
                'preco_venda' => $pd->preco_venda,
                'categoria' => $pd->categoria,
                'ativo' => match ($pd->ativo) {
                    false => 'Não',
                    true => 'Sim',
                },
            ]);

        return Inertia::render('Cadastros/CadastroIndex', [
            'tutores' => $tutores,
            'pets' => $pets,
            'todosTutores' => $todosTutores,
            'produtos' => $produtos,
            'activeTab' => $request->input('tab', 'Tutores'),
        ]);
    }
}
