<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UsuarioController extends Controller
{

    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required',
            'sobrenome' => 'required',
            'email' => 'required|email|unique:usuarios,email',
            'password' => 'required'
        ]);

        $user = Usuario::create(['nome' => $request->nome,
        'sobrenome' => $request->sobrenome,
        'email' => $request->email,
        'password' => bcrypt($request->password),
        'foto' => null]);

        Auth::login($user);

    return redirect()->route('perfil') 
        ->with('success', 'Cadastro realizado com sucesso! Seja bem-vindo(a), ' . $user->nome . '!');
    }

    public function perfil()
    {
    $usuario = Auth::user();

    $historico = $usuario->carrinho()
        ->with('produto') // pega nome do produto pelo id
        ->latest()
        ->get();

    return view('perfil', compact('usuario', 'historico'));
    }

public function atualizarPerfil(Request $request)
{
    $usuario = Auth::user();

    $request->validate([
        'nome' => 'required|string',
        'sobrenome' => 'required|string',
        'novaSenha' => 'nullable|string',
        'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    $usuario->nome = $request->nome;
    $usuario->sobrenome = $request->sobrenome;

    if ($request->filled('novaSenha')) {
        $usuario->password = bcrypt($request->novaSenha);
    }

    // Remover foto atual se checkbox estiver marcado
    if ($request->has('remover_foto') && $usuario->foto) {
        $fotoPath = public_path('img/fotos_perfil/' . $usuario->foto);
        if (file_exists($fotoPath)) {
            unlink($fotoPath);
        }
        $usuario->foto = null;
    }

    // Nova foto enviada
    if ($request->hasFile('foto')) {
        // Apagar antiga
        if ($usuario->foto) {
            $fotoAntiga = public_path('img/fotos_perfil/' . $usuario->foto);
            if (file_exists($fotoAntiga)) {
                unlink($fotoAntiga);
            }
        }

        // Gerar nome único e mover
        $file = $request->file('foto');
        $nomeFoto = uniqid() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('img/fotos_perfil'), $nomeFoto);
        $usuario->foto = $nomeFoto;
    }

    $usuario->save();

    return redirect()->route('perfil')->with('success', 'Perfil atualizado com sucesso!');
}


}
