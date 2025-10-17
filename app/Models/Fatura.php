<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fatura extends Model
{
    protected $fillable = [
        'user_id',
        'categoria_id',
        'nome',
        'extra',
        'valor',
        'tipo_pagamento',
        'uuid',
        'data',
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function categoria(){
        return $this->belongsTo(Categoria::class);
    }
}
