<?php

namespace App\Http\Controllers;

use App\Models\Carrinho;
use Illuminate\Http\Request;
   use Illuminate\Support\Facades\Auth;

class CarrinhoController extends Controller
{


public function finalizar(Request $request)
{
    try {
        $user = Auth::user();

        if (!$user) {
            return response()->json(['status' => 'erro', 'mensagem' => 'Usuário não autenticado.'], 401);
        }

        $itens = $request->input('itens');
        $tipoPagamento = $request->input('tipo_pagamento');

        if (!in_array($tipoPagamento, ['PIX', 'Debito', 'Credito', 'Boleto'])) {
            return response()->json(['status' => 'erro', 'mensagem' => 'Tipo de pagamento inválido.'], 400);
        }

        if (!is_array($itens) || count($itens) == 0) {
            return response()->json(['status' => 'erro', 'mensagem' => 'Carrinho vazio ou inválido.'], 400);
        }

        foreach ($itens as $item) {
            \App\Models\Carrinho::create([
                'usuario_id' => $user->id,
                'produto_id' => $item['id'],
                'quantidade' => $item['quantidade'],
                'tipo_pagamento' => $tipoPagamento,
            ]);
        }

        return response()->json(['status' => 'ok', 'mensagem' => 'Compra finalizada com sucesso!']);
    } catch (\Throwable $e) {
        return response()->json([
            'status' => 'erro',
            'mensagem' => 'Erro inesperado',
            'detalhe' => $e->getMessage(),
        ], 500);
    }
}
}
