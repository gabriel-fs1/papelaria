<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Usuario extends Authenticatable
{
    protected $table = 'usuarios'; 
    protected $fillable = ['nome', 'sobrenome', 'email', 'password', 'foto'];

    public function carrinho()
{
    return $this->hasMany(Carrinho::class, 'usuario_id');
}

public function avaliacoes()
    {
        return $this->hasMany(Avaliacao::class, 'usuario_id');
    }
}
