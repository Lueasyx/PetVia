<?php

namespace App\Http\Controllers;

use App\Models\Pet;
use App\Models\Produto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PetController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    public function store(Request $request)
    {
        $dados = $request->input('data.dados');

        $validator = Validator::make($dados, [
            'nome' => 'required|string|max:50',
            'especie' => 'required|string|max:30',
            'raca' => 'required|string|max:50',
            'sexo' => 'required|in:M,F',
            'data_nascimento' => 'nullable|date',
            'id_tutor' => 'required|integer|exists:tutor,id_tutor',
        ]);

        if ($validator->fails()) {
            dd([
                'erros' => $validator->errors()->all(),
                'dados_recebidos' => $dados,
            ]);
        }

        Pet::create($validator->validated());

        return back()->with('sucesso', 'Cadastrado com sucesso!');
    }


    public function update(Request $request, string $id)
    {
        $pet = Pet::findOrFail($id);

        $dados = $request->input('data.dados');

        $validator = Validator::make($dados, [
            'nome' => 'required|string|max:50',
            'especie' => 'required|string|max:30',
            'raca' => 'required|string|max:50',
            'sexo' => 'required|in:M,F',
            'data_nascimento' => 'nullable|date',
            'id_tutor' => 'required|integer|exists:tutor,id_tutor',
        ]);


        $pet->update($validator->validated());

        return back()->with('success', 'Agendamento atualizado com sucesso!');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $pet = Pet::findOrFail($id);
        $pet->delete();

        return back()->with('sucesso', 'Produto removido com sucesso!');
    }
}
