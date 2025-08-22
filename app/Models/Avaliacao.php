<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Avaliacao extends Model
{
    protected $table = 'avaliacao';
    protected $fillable = ['produto_id', 'usuario_id', 'comentario', 'nota'];

        public function usuario()
{
    return $this->belongsTo(Usuario::class, 'usuario_id');
}

public function produto()
{
    return $this->belongsTo(Produto::class, 'produto_id');
}
}
