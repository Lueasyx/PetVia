<?php

namespace App\Http\Controllers;

use App\Models\Produto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProdutoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->input('data.dados'), [
            'nome' => 'required|string|max:100',
            'descricao' => 'nullable|string',
            'categoria' => 'required|string',
            'preco_venda' => 'required|numeric|min:0',
            'ativo' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            dd([
                'erros' => $validator->errors()->all(),
                'dados_recebidos' => $request->input('data.dados'),
            ]);
        }

        $validated = $validator->validated();
        Produto::create($validated);

        return back()->with('sucesso', 'Produto cadastrado com sucesso!');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $produto = Produto::findOrFail($id);

        $validator = Validator::make($request->input('data.dados'), [
            'nome' => 'required|string|max:100',
            'descricao' => 'nullable|string',
            'categoria' => 'required|string',
            'preco_venda' => 'required|numeric|min:0',
            'ativo' => 'boolean',
        ]);

        if ($validator->fails()) {
            dd([
                'erros' => $validator->errors()->all(),
                'dados_recebidos' => $request->input('data.dados'),
            ]);
        }

        $validated = $validator->validated();
        $produto->update($validated);

        return back()->with('sucesso', 'Produto atualizado com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {

        $produto = Produto::findOrFail($id);
        $produto->delete();

        return back()->with('success', 'Produto deletado com sucesso!');
    }
}
