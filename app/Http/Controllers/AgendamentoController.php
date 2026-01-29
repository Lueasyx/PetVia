<?php

namespace App\Http\Controllers;

use App\Models\Agendamento;
use App\Models\Pet;
use App\Models\Servico;
use App\Models\Tutor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Inertia\Inertia;

class AgendamentoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $agendamentos = Agendamento::with(['tutor', 'pet', 'servico'])
            ->orderBy('id', 'asc')
            ->paginate(15);

        $tutores = Tutor::orderBy('nome')
            ->get()
            ->map(fn ($t) => [
                'id' => $t->id_tutor,
                'nome' => $t->nome,
            ]);

        $pets = Pet::orderBy('nome')
            ->get()
            ->map(fn ($p) => [
                'id' => $p->id_pet,
                'nome' => $p->nome,
                'id_tutor' => $p->id_tutor,
            ]);

        $servicos = Servico::where('ativo', true)
            ->orderBy('nome')
            ->get()
            ->map(function ($servico) {
                return [
                    'id' => $servico->id_servico,
                    'nome' => $servico->nome,
                    'preco' => (float) $servico->preco,
                ];
            });

        return Inertia::render('Agendamentos/AgendamentosIndex', [
            'agendamentos' => $agendamentos,
            'tutores' => $tutores,
            'pets' => $pets,
            'servicos' => $servicos,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->input('data.dados'), [
            'tutor_id' => 'required|exists:tutor,id_tutor',
            'pet_id' => 'required|exists:pet,id_pet',
            'servico_id' => 'required|exists:servico,id_servico',
            'data' => 'required|date',
            'hora' => 'required|date_format:H:i',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator);
        }

        $validated = $validator->validated();

        $validated['hora'] = $validated['hora'].':00';

        Agendamento::create($validated);

        return back()->with('success', 'Agendamento criado com sucesso!');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $agendamento = Agendamento::findOrFail($id);

        $validator = Validator::make($request->input('data.dados'), [
            'tutor_id' => 'sometimes|exists:tutor,id_tutor',
            'pet_id' => 'sometimes|exists:pet,id_pet',
            'servico_id' => 'sometimes|exists:servico,id_servico',
            'data' => 'sometimes|date',
            'hora' => 'sometimes|date_format:H:i:s',
        ]);

        if ($validator->fails()) {
            dd([
                'erros' => $validator->errors()->all(),
                'dados_recebidos' => $request->input('data.dados'),
            ]);
        }

        $validated = $validator->validated();
        $agendamento->update($validated);

        return back()->with('success', 'Agendamento atualizado com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $agendamento = Agendamento::findOrFail($id);
        $agendamento->delete();

        return redirect()->route('agendamentoIndex')
            ->with('success', 'Agendamento deletado com sucesso!');
    }
}
