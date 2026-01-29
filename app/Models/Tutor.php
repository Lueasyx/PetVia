<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tutor extends Model
{
    protected $table = 'tutor';
    protected $primaryKey = 'id_tutor';
    public $timestamps = false;

    protected $fillable = [
        'nome',
        'telefone',
    ];

    protected $casts = [
        'data_cadastro' => 'datetime',
    ];

    public function pets(): hasMany
    {
        return $this->hasMany(Pet::class, 'id_tutor', 'id_tutor');
    }

    public function vendas(): HasMany
    {
        return $this->hasMany(Venda::class, 'id_tutor', 'id_tutor');
    }

    public function agendamentos(): HasMany
    {
        return $this->hasMany(Agendamento::class);
    }

    public function scopeAtivos($query)
    {
        return $query->where('data_cadastro');
    }

    public function getTelefoneFormatado(): string
    {
        $telefone = preg_replace('/\D/', '', $this->telefone);

        if (strlen($telefone) === 11) {
            return sprintf('(%s) %s-%s',
                substr($telefone, 0, 2),
                substr($telefone, 2, 5),
                substr($telefone, 7)
            );
        }

        return $this->telefone;
    }
}
