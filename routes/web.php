<?php

use App\Http\Controllers\SiteController;
use App\Http\Controllers\ProdutoController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\CarrinhoController;
use App\Http\Controllers\AvaliacaoController;
use App\Http\Controllers\AuthController;

// Páginas estáticas via SiteController
Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/suporte', [SiteController::class, 'suporte'])->name('suporte');
Route::get('/sobre-nos', [SiteController::class, 'sobreNos'])->name('sobre-nos');
Route::get('/registrar-produto', [SiteController::class, 'registrarProduto'])->name('registrar-produto');
Route::get('/cadastro', [SiteController::class, 'cadastro'])->name('cadastro');
Route::get('/login', [SiteController::class, 'login'])->name('login');
Route::get('/perfil', [SiteController::class, 'perfil'])->name('perfil');
Route::get('/detalhes-produto', [SiteController::class, 'detalhesProduto'])->name('detalhes-produto');

Route::resource('produtos', ProdutoController::class);
Route::resource('usuarios', UsuarioController::class);
Route::resource('carrinho', CarrinhoController::class);
Route::resource('avaliacao', AvaliacaoController::class);
 
Route::get('/perfil', [UsuarioController::class, 'perfil'])->middleware('auth')->name('perfil');
Route::post('/perfil/atualizar', [UsuarioController::class, 'atualizarPerfil'])->middleware('auth')->name('perfil.atualizar');

Route::post('logout', [AuthController::class, 'logout'])->name('logout');
Route::post('login', [AuthController::class, 'login'])->name('login');

Route::get('/api/produtos', [ProdutoController::class, 'getProdutosJson'])->name('api.produtos');

Route::post('/carrinho/finalizar', [CarrinhoController::class, 'finalizar'])->name('carrinho.finalizar')->middleware('auth');

Route::get('/produtos/{id}', [ProdutoController::class, 'show'])->name('produtos.show');
Route::post('/avaliacoes', [AvaliacaoController::class, 'store'])->middleware('auth')->name('avaliacoes.store');
