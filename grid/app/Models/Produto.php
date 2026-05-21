<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produto extends Model
{
    protected $table = 'produtos';

    protected $fillable = [
        'nome',
        'codigo',
        'fabricante',
        'preco',
        'quantidade',
        'nivel_minimo',
        'controlado',
        'lote',
        'data_validade',
        'principio_ativo',
        'categoria',
    ];

    public function movimentos()
    {
        return $this->hasMany(Movimento::class);
    }
}