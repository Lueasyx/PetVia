<?php

namespace App\Http\Controllers;

use App\Models\Tutor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TutorController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->input('data.dados'), [
            'id_tutor' => 'nullable|exists:tutor,id_tutor',
            'nome' => 'required|string|max:100',
            'telefone' => 'required|string|max:20',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator);
        }

        $validated = $validator->validated();
        Tutor::create($validated);

        return back()->with('success', 'Tutor cadastrado com sucesso!');

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $tutor = Tutor::findOrFail($id);

        $validator = Validator::make($request->input('data.dados'), [
            'nome' => 'required|string|max:100',
            'telefone' => 'required|string|max:20',
        ]);

        if ($validator->fails()) {
            dd([
                'erros' => $validator->errors()->all(),
                'dados_recebidos' => $request->input('data.dados'),
            ]);
        }

        $validated = $validator->validated();
        $tutor->update($validated);

        return back()->with('success', 'Agendamento atualizado com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $tutor = Tutor::findOrFail($id);
        $tutor->delete();

        if ($tutor) {
            return back()->with('success', 'Agendamento atualizado com sucesso!');
        } else {
            return back()->with('erro');
        }

    }
}
