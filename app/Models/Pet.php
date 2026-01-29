<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pet extends Model
{
    protected $table = 'pet';

    protected $primaryKey = 'id_pet';

    public $timestamps = false;

    protected $fillable = [
        'nome',
        'especie',
        'raca',
        'sexo',
        'data_nascimento',
        'id_tutor',
    ];

    protected $casts = [
        'data_nascimento' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function tutor(): BelongsTo
    {
        return $this->belongsTo(Tutor::class, 'id_tutor', 'id_tutor');
    }

    public function agendamentos(): HasMany
    {
        return $this->hasMany(Agendamento::class, 'pet_id', 'id_pet');
    }

    public function scopeEspecie($query, $especie)
    {
        return $query->where('especie', $especie);
    }

    public function scopeTutor($query, $tutorId)
    {
        return $query->where('id_tutor', $tutorId);
    }

    public function getIdadeAttribute(): array
    {
        $nascimento = $this->data_nascimento;
        $hoje = now();

        $anos = $hoje->diffInYears($nascimento);
        $meses = $hoje->copy()->subYears($anos)->diffInMonths($nascimento);

        return [
            'anos' => $anos,
            'meses' => $meses,
            'texto' => $anos > 0 ? "{$anos} ano(s) e {$meses} mês(s)" : "{$meses} mês(es)",
        ];
    }

    public function getNomeCompletoAttribute(): string
    {
        return "{$this->nome} ({$this->especie}";
    }
}
