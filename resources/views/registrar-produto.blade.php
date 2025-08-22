@extends('templates.base-template')

@section('header')
<x-header></x-header>
@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/css.css') }}">
@endpush

@section('content')
<main>
<!-- Formulário para Adicionar Novos Produtos -->
<div class="container mb-5">
    <h3 class="text-center mb-4">Adicionar Novo Produto</h3>
    <form action="{{ route('produtos.store') }}" method="POST" id="formulario-produto" enctype="multipart/form-data">
    @csrf
        <div class="row">
            <!-- Nome do Produto -->
            <div class="col-md-6 mb-3">
                <label for="nome" class="form-label">Nome:</label>
                <input type="text" class="form-control" id="nome" name="nome" required>
            </div>
            <!-- Descrição do Produto -->
            <div class="col-md-6 mb-3">
                <label for="descricao" class="form-label">Descrição:</label>
                <textarea class="form-control" id="descricao" name="descricao" rows="3" required></textarea>
            </div>
            <!-- Preço do Produto -->
            <div class="col-md-6 mb-3">
                <label for="preco" class="form-label">Preço:</label>
                <input type="number" class="form-control" id="preco" name="preco" step="0.01" required>
            </div>
            <!-- Categoria do Produto -->
            <div class="col-md-6 mb-3">
                <label for="categoria" class="form-label">Categoria:</label>
                <select class="form-select" id="categoria" name="categoria" required>
                    <option value="">Selecione uma categoria</option>
                    <option value="Cadernos">Cadernos</option>
                    <option value="Canetas">Canetas</option>
                    <option value="Lapis">Lápis</option>
                    <option value="Mochilas">Mochilas</option>
                    <option value="Acessórios">Acessórios</option>
                </select>
            </div>
            <!-- Imagem do Produto -->
            <div class="col-md-12 mb-3">
                <label for="foto" class="form-label">Imagem:</label>
                <input type="file" class="form-control" id="foto" name="foto" accept="image/*" required>
            </div>
        </div>
        <!-- Botão de Envio -->
        <button type="submit" class="btn btn-success w-100">Adicionar Produto</button>
    </form>
</div>
</main>

<x-rodape ano="{{ date('Y') }}"></x-rodape>
@endsection

@push('scripts')
    
   <x-footer></x-footer>
@endpush