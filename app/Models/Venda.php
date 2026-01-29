<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Venda extends Model
{
    protected $table = 'venda';
    protected $primaryKey = 'id_venda';
    protected $fillable = [
        'id_tutor',
        'data_venda',
        'valor_total',
        'forma_pagamento',
    ];
    protected $casts = [
        'data_venda' => 'datetime',
        'valor_total' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
    public function tutor(): BelongsTo
    {
        return $this->belongsTo(Tutor::class, 'id_tutor', 'id_tutor');
    }
    public function itens(): HasMany
    {
        return $this->hasMany(ItemVenda::class, 'id_venda', 'id_venda');
    }
    public function scopeHoje($query)
    {
        return $query->whereDate('data_venda', now()->toDateString());
    }
    public function scopeDoMes($query, ?int $mes = null, ?int $ano = null)
    {
        $mes = $mes ?? now()->month;
        $ano = $ano ?? now()->year;

        return $query->whereYear('data_venda', $ano)
            ->whereMonth('data_venda', $mes);
    }
    public function scopePorPeriodo($query, string $dataInicio, string $dataFim)
    {
        return $query->whereBetween('data_venda', [$dataInicio, $dataFim]);
    }
    public function scopePorFormaPagamento($query, string $formaPagamento)
    {
        return $query->where('forma_pagamento', $formaPagamento);
    }
    public function scopeDoTutor($query, int $tutorId)
    {
        return $query->where('id_tutor', $tutorId);
    }
    public function calcularTotal(): float
    {
        return $this->itens->sum(function ($item) {
            return $item->quantidade * $item->preco_unitario;
        });
    }
    public function atualizarValorTotal(): bool
    {
        $this->valor_total = $this->calcularTotal();
        return $this->save();
    }
    public function getValorTotalFormatadoAttribute(): string
    {
        return 'R$ ' . number_format($this->valor_total, 2, ',', '.');
    }
    public function getDataVendaFormatadaAttribute(): string
    {
        return $this->data_venda->format('d/m/Y H:i');
    }
    public function getFormaPagamentoNomeAttribute(): string
    {
        $formas = [
            'dinheiro' => 'Dinheiro',
            'cartao_credito' => 'Cartão de Crédito',
            'cartao_debito' => 'Cartão de Débito',
            'pix' => 'PIX',
            'transferencia' => 'Transferência',
        ];

        return $formas[$this->forma_pagamento] ?? $this->forma_pagamento;
    }
    public function getQuantidadeTotalItensAttribute(): int
    {
        return $this->itens->sum('quantidade');
    }
}
