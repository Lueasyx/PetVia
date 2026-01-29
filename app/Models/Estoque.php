<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Estoque extends Model
{
    protected $table = 'estoque';
    protected $primaryKey = 'id_estoque';
    protected $fillable = [
        'id_produto',
        'quantidade',
        'quantidade_minima',
    ];
    protected $casts = [
        'quantidade' => 'integer',
        'quantidade_minima' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function produto(): BelongsTo
    {
        return $this->belongsTo(Produto::class, 'id_produto', 'id_produto');
    }
    public function scopeBaixos($query)
    {
        return $query->whereRaw('quantidade <= quantidade_minima');
    }
    public function scopeZerados($query)
    {
        return $query->where('quantidade', 0);
    }
    public function scopeAdequados($query)
    {
        return $query->whereRaw('quantidade > quantidade_minima');
    }
    public function adicionar(int $quantidade): bool
    {
        $this->quantidade += $quantidade;
        return $this->save();
    }
    public function remover(int $quantidade): bool
    {
        if ($this->quantidade < $quantidade) {
            return false;
        }

        $this->quantidade -= $quantidade;
        return $this->save();
    }
    public function temDisponivel(int $quantidade): bool
    {
        return $this->quantidade >= $quantidade;
    }
    public function getStatusAttribute(): string
    {
        if ($this->quantidade == 0) {
            return 'Esgotado';
        }

        if ($this->quantidade <= $this->quantidade_minima) {
            return 'Baixo';
        }

        return 'Adequado';
    }
    public function getStatusCorAttribute(): string
    {
        switch ($this->status) {
            case 'Esgotado':
                return 'red';
            case 'Baixo':
                return 'yellow';
            case 'Adequado':
                return 'green';
            default:
                return 'gray';
        }
    }
    public function getPorcentagemMinimaAttribute(): float
    {
        if ($this->quantidade_minima == 0) {
            return 100;
        }

        return ($this->quantidade / $this->quantidade_minima) * 100;
    }
}
