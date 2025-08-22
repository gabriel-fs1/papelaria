@extends('templates.base-template')

@section('header')
    <x-header></x-header>
@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/css.css') }}">
@endpush

@section('content')
<section class="container py-5">
    <h2 class="mb-4 text-center">Detalhes do Produto</h2>
    <div class="row">
        <!-- Imagem -->
        <div class="col-md-3 d-flex justify-content-center align-items-center">
            <img src="{{ asset('img/produtos/' . $produto->foto) }}" class="img-fluid img-produto-padrao" alt="{{ $produto->nome }}">
        </div>
        <!-- Informações -->
        <div class="col-md-6">
            <h3>{{ $produto->nome }}</h3>
            <p>{{ $produto->descricao }}</p>
            <p><strong>Preço:</strong> R$ {{ number_format($produto->preco, 2, ',', '.') }}</p>
            <p><strong>Categoria:</strong> {{ $produto->categoria }}</p>
            <p><strong>Média:</strong> {{ $media }} ★ ({{ $total }} avaliações)</p>
            <!-- <button type="button" class="btn btn-warning w-100" data-id="${produto.id}">Adicionar ao Carrinho</button> -->
        </div>
    </div>

    <hr class="my-5">

    <!-- Avaliações -->
    <div class="mt-4">
        <h4>Avaliações</h4>
        @if($avaliacoes->isEmpty())
            <p class="text-muted">Nenhuma avaliação ainda.</p>
        @else
            @foreach($avaliacoes as $av)
    <div class="card mb-3">
        <div class="card-body d-flex">
            <div class="me-3">
                {!! gerarAvatar($av->usuario->nome, $av->usuario->sobrenome, $av->usuario->foto ?? null, 48) !!}
            </div>
            <div>
                <h5 class="mb-1">{{ $av->usuario->nome }} {{ $av->usuario->sobrenome }}</h5>
                <small class="text-muted">{{ $av->created_at->format('d/m/Y H:i') }}</small>
                <p class="mb-1">{{ str_repeat('★', $av->nota) }} ({{ $av->nota }})</p>
                <p class="mb-0">{{ $av->comentario }}</p>
            </div>
        </div>
    </div>
@endforeach
        @endif
    </div>

    <hr class="my-4">

    <!-- Formulário de Avaliação -->
    <h4>Deixe sua Avaliação</h4>
    @auth
    <form method="POST" action="{{ route('avaliacoes.store') }}" class="row g-3">
        @csrf
        <input type="hidden" name="produto_id" value="{{ $produto->id }}">
        <div class="col-md-6">
            <label for="nota" class="form-label">Estrelas</label>
            <select name="nota" class="form-select" required>
                <option value="">Escolha</option>
                @for($i = 1; $i <= 5; $i++)
                    <option value="{{ $i }}">{{ $i }} estrela{{ $i > 1 ? 's' : '' }}</option>
                @endfor
            </select>
        </div>
        <div class="col-md-6">
            <label for="comentario" class="form-label">Comentário</label>
            <textarea name="comentario" class="form-control" rows="2" required></textarea>
        </div>
        <div class="col-12">
            <button type="submit" class="btn btn-primary">Enviar Avaliação</button>
        </div>
    </form>
    @else
        <p class="text-muted">Você precisa <a href="{{ route('login') }}">entrar</a> para avaliar.</p>
    @endauth
</section>

<x-rodape ano="{{ date('Y') }}"></x-rodape>
@endsection

@push('scripts')
<x-footer></x-footer>
@endpush
