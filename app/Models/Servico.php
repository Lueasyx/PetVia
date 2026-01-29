<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Servico extends Model
{
    protected $table = 'servico';

    protected $primaryKey = 'id_servico';

    protected $fillable = [
        'nome',
        'descricao',
        'preco',
        'ativo',
    ];

    protected $casts = [
        'preco' => 'decimal:2',
        'ativo' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function agendamentos(): HasMany
    {
        return $this->hasMany(Agendamento::class);
    }

    public function scopeAtivos($query)
    {
        return $query->where('ativo', true);
    }

    public function scopeInativos($query)
    {
        return $query->where('ativo', false);
    }

    public function scopeOrdenarPorPreco($query, string $direcao = 'asc')
    {
        return $query->orderBy('preco', $direcao);
    }

    public function getPrecoFormatadoAttribute(): string
    {
        return 'R$ '.number_format($this->preco, 2, ',', '.');
    }

    public function getStatusAttribute(): string
    {
        return $this->ativo ? 'Ativo' : 'Inativo';
    }
}
