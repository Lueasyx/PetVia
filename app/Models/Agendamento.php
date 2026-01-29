<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Agendamento extends Model
{
    protected $table = 'agendamentos';

    protected $primaryKey = 'id';

    protected $fillable = [
        'tutor_id',
        'pet_id',
        'servico_id',
        'data',
        'hora'
    ];

    protected $casts = [
        'data' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function tutor(): BelongsTo
    {
        return $this->belongsTo(Tutor::class, 'tutor_id', 'id_tutor');
    }

    public function pet(): BelongsTo
    {
        return $this->belongsTo(Pet::class, 'pet_id', 'id_pet');
    }

    public function servico(): BelongsTo
    {
        return $this->belongsTo(Servico::class, 'servico_id', 'id_servico');
    }

    public function scopeFuturos($query)
    {
        return $query->where('data', '>=', now()->toDateString());
    }

    public function scopeHoje($query)
    {
        return $query->whereDate('data', now()->toDateString());
    }

    public function scopePorData($query, string $data)
    {
        return $query->whereDate('data', $data);
    }

    public function scopePorPeriodo($query, string $dataInicio, string $dataFim)
    {
        return $query->whereBetween('data', [$dataInicio, $dataFim]);
    }

    public function scopeDoTutor($query, int $tutorId)
    {
        return $query->where('tutor_id', $tutorId);
    }

    public function scopeDoPet($query, int $petId)
    {
        return $query->where('pet_id', $petId);
    }

    public function getDataHoraFormatadaAttribute(): string
    {
        return $this->data->format('d/m/Y').' às '.substr($this->hora, 0, 5);
    }

    public function getJaPassouAttribute(): bool
    {
        $dataHora = $this->data->format('Y-m-d').' '.$this->hora;

        return strtotime($dataHora) < time();
    }

    public function getStatusAttribute(): string
    {
        if ($this->ja_passou) {
            return 'Concluído';
        }

        if ($this->data->isToday()) {
            return 'Hoje';
        }

        if ($this->data->isTomorrow()) {
            return 'Amanhã';
        }

        return 'Agendado';
    }
}
