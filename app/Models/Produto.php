<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produto extends Model
{
    protected $table = 'produtos';
    protected $fillable = ['nome', 'descricao', 'preco', 'foto', 'categoria'];

    public function avaliacoes()
    {
        return $this->hasMany(Avaliacao::class, 'produto_id');
    }
}
