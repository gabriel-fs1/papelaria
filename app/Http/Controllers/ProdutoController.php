<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produto;
use App\Models\Avaliacao;
use App\Models\Usuario;
use Illuminate\Support\Facades\Auth;

class ProdutoController extends Controller
{
    // Lista todos os produtos
public function getProdutosJson()
{
    $produtos = Produto::all();

    // Opcional: transforma o caminho da imagem em uma URL acessível
    $produtos->transform(function ($produto) {
        $produto->imagem = asset('img/produtos/' . $produto->foto);
        return $produto;
    });

    return response()->json($produtos);
}

    // // Mostra detalhes de um produto
    // public function show($id)
    // {
    //     $produto = Produto::findOrFail($id);
    //     return view('produtos.show', compact('produto'));
    // }

    public function show($id)
{
    $produto = Produto::findOrFail($id);

    $avaliacoes = $produto->avaliacoes()->with('usuario')->latest()->get();

    $media = round($avaliacoes->avg('nota'), 1);
    $total = $avaliacoes->count();

    return view('detalhes-produto', compact('produto', 'avaliacoes', 'media', 'total'));
}

    public function salvarAvaliacao(Request $request)
    {
        $request->validate([
            'produto_id' => 'required|exists:produtos,id',
            'comentario' => 'required|string|max:255',
            'nota' => 'required|integer|between:1,5',
            
        ]);

        Avaliacao::create([
            'usuario_id' => auth()->id(),
            'produto_id' => $request->produto_id,
            'comentario' => $request->comentario,
            'nota' => $request->nota,
            
        ]);

        return redirect()->route('produtos.show', $request->produto_id)->with('success', 'Avaliação enviada!');
    }


    // Exibe formulário de cadastro
    public function create()
    {
        return view('registrar-produto');
    }

    // Salva novo produto
    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required',
            'descricao' => 'required',
            'preco' => 'required|numeric',
            'foto' => 'required|image|mimes:jpg,jpeg,png,gif|max:2048',
            'categoria' => 'required'
        ]);

        $data = $request->except('foto');

    if ($request->hasFile('foto') && $request->file('foto')->isValid()) {
        $foto = $request->file('foto');
        $nomeFoto = uniqid() . '.' . $foto->getClientOriginalExtension();
        $foto->move(public_path('img/produtos'), $nomeFoto);
        $data['foto'] = $nomeFoto;
    }

        Produto::create($data);

        return redirect()->route('home')->with('success', 'Produto cadastrado!');
    }

    // Exibe formulário de edição
    public function edit($id)
    {
        $produto = Produto::findOrFail($id);
        return view('produtos.edit', compact('produto'));
    }

    // Atualiza produto no banco
    public function update(Request $request, $id)
    {
        $produto = Produto::findOrFail($id);
        $produto->update($request->all());

        return redirect()->route('index')->with('success', 'Produto atualizado!');
    }

    // Remove produto
    public function destroy($id)
    {
        $produto = Produto::findOrFail($id);
        $produto->delete();

        return redirect()->route('produtos.index')->with('success', 'Produto excluído!');
    }
}