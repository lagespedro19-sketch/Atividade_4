<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Movimento extends Model
{
    protected $table = 'movimentos';

    protected $fillable = [
        'produto_id',
        'usuario',
        'tipo_movimentacao',
        'quantidade',
        'observacao',
    ];

    public function produto()
    {
        return $this->belongsTo(Produto::class);
    }
}