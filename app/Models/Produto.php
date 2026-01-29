<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produto extends Model
{
    protected $table = 'produto';

    protected $primaryKey = 'id_produto';
    public $timestamps = false;

    protected $fillable = [
        'nome',
        'descricao',
        'preco_venda',
        'categoria',
        'ativo',
    ];

    protected $casts = [
        'preco_venda' => 'decimal:2',
        'ativo' => 'boolean',
    ];

    public function estoque(): HasOne
    {
        return $this->hasOne(Estoque::class, 'id_produto', 'id_produto');
    }

    public function itensVenda(): HasMany
    {
        return $this->hasMany(ItemVenda::class, 'id_produto', 'id_produto');
    }

    public function scopeAtivos($query)
    {
        return $query->where('ativo', true);
    }

    public function scopeInativos($query)
    {
        return $query->where('ativo', false);
    }

    public function scopePorCategoria($query, string $categoria)
    {
        return $query->where('categoria', $categoria);
    }

    public function scopeEstoqueBaixo($query)
    {
        return $query->whereHas('estoque', function ($query) {
            $query->whereRaw('quantidade <= quantidade_minima');
        });
    }

    public function scopeSemEstoque($query)
    {
        return $query->whereHas('estoque', function ($query) {
            $query->where('quantidade', 0);
        });
    }

    public function getPrecoFormatadoAttribute(): string
    {
        return 'R$ '.number_format($this->preco_venda, 2, ',', '.');
    }

    public function getStatusAttribute(): string
    {
        return $this->ativo ? 'Ativo' : 'Inativo';
    }

    public function getEstoqueBaixoAttribute(): bool
    {
        if (! $this->estoque) {
            return false;
        }

        return $this->estoque->quantidade <= $this->estoque->quantidade_minima;
    }

    public function getSemEstoqueAttribute(): bool
    {
        if (! $this->estoque) {
            return true;
        }

        return $this->estoque->quantidade == 0;
    }
}
