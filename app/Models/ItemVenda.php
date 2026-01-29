<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ItemVenda extends Model
{
    protected $table = 'item_venda';

    protected $primaryKey = 'id_item_venda';

    protected $fillable = [
        'id_venda',
        'id_produto',
        'quantidade',
        'preco_unitario',
    ];

    protected $casts = [
        'quantidade' => 'integer',
        'preco_unitario' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function venda(): BelongsTo
    {
        return $this->belongsTo(Venda::class, 'id_venda', 'id_venda');
    }

    public function produto(): BelongsTo
    {
        return $this->belongsTo(Produto::class, 'id_produto', 'id_produto');
    }

    public function getSubtotalAttribute(): float
    {
        return $this->quantidade * $this->preco_unitario;
    }

    public function getSubtotalFormatadoAttribute(): string
    {
        return 'R$ '.number_format($this->subtotal, 2, ',', '.');
    }

    public function getPrecoUnitarioFormatadoAttribute(): string
    {
        return 'R$ '.number_format($this->preco_unitario, 2, ',', '.');
    }

    public function verificarEstoque(): bool
    {
        $estoque = $this->produto->estoque;

        if (! $estoque) {
            return false;
        }

        return $estoque->temDisponivel($this->quantidade);
    }

    public function darBaixaEstoque(): bool
    {
        $estoque = $this->produto->estoque;

        if (! $estoque) {
            return false;
        }

        return $estoque->remover($this->quantidade);
    }

    public function reverterBaixaEstoque(): bool
    {
        $estoque = $this->produto->estoque;

        if (! $estoque) {
            return false;
        }

        return $estoque->adicionar($this->quantidade);
    }

    protected static function boot(): void
    {
        parent::boot();

        static::created(function ($item) {
            $item->darBaixaEstoque();
        });

        static::deleted(function ($item) {
            $item->reverterBaixaEstoque();
        });
    }
}
