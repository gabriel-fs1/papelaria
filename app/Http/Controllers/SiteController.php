<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SiteController extends Controller
{
    public function home()
    {
        return view('index');
    }

    public function suporte()
    {
        return view('suporte');
    }

    public function sobreNos()
    {
        return view('sobre-nos');
    }

    public function registrarProduto()
    {
        return view('registrar-produto');
    }

    public function cadastro()
    {
        return view('cadastro');
    }

    public function login()
    {
        return view('login');
    }

    public function perfil()
    {
        return view('perfil');
    }

    public function detalhesProduto()
    {
        return view('detalhes-produto');
    }
}