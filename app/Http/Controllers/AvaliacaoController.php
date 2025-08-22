<?php

namespace App\Http\Controllers;

use App\Models\Produto;
use App\Models\Avaliacao;
use App\Models\Usuario;
use Illuminate\Http\Request;

class AvaliacaoController extends Controller
{
        public function store(Request $request)
{
    $request->validate([
        'produto_id' => 'required|exists:produtos,id',
        'nota' => 'required|integer|min:1|max:5',
        'comentario' => 'nullable|string|max:500',
    ]);

    Avaliacao::create([
        'usuario_id' => auth()->id(),
        'produto_id' => $request->produto_id,
        'nota' => $request->nota,
        'comentario' => $request->comentario,
    ]);

    return redirect()->route('produtos.show', $request->produto_id)->with('success', 'Avaliação enviada!');
}

}
