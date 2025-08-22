@extends('templates.base-template')

@section('header')
<x-header></x-header>
@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/css.css') }}">
    
@endpush

@section('content')

<header class="banner">
        <div class="container text-center py-5">
            <h1 class="display-4 text-white">Ofertas Imperdíveis</h1>
            <p class="lead text-white">Encontre os melhores produtos escolares com preços incríveis!</p>
        </div>
    </header>


<section class="py-5">
    <div class="container">
        
        <h2 class="text-center mb-5">Nossos Produtos</h2>
        <div class="row">

        </div>
    </div>
</section>


<div class="container mb-4">
    <h5 class="mb-3">Filtrar Produtos</h5>
    <div class="row" id="filtros-container">
        <div class="col-md-6 mb-3">
            <x-filtro tipo="Categoria" id="filtroCategoria"/>
        </div>
        <div class="col-md-6 mb-3">
            <x-filtro tipo="Preço" id="filtroPreco"/>
        </div>
    </div>
    <button id="limparFiltros" class="btn btn-secondary w-100">Limpar Filtros</button>
</div>

<x-rodape ano="{{ date('Y') }}"></x-rodape>
@endsection

@push('scripts')
   <x-footer></x-footer>
@endpush