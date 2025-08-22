@extends('templates.base-template')

@section('header')
<x-header></x-header>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/css.css') }}">
@endpush

@section('content')
<main>
    @if(Auth::check())
    <x-boas-vindas :nome="Auth::user()->nome" />
@endif
<div class="perfil-container">
    <div class="perfil-header">
        <h2>
            <div style="width: 32px; height: 32px; border-radius: 50%; overflow: hidden; display: flex; align-items: center; justify-content: center;">
    @if ($usuario->foto)
        <img src="{{ asset('img/fotos_perfil/' . $usuario->foto) }}" alt="Foto de Perfil" style="width: 100%; height: 100%; object-fit: cover;">
    @else
        <div style="width: 100%; height: 100%; background: #3498db; color: white; font-weight: bold; display: flex; align-items: center; justify-content: center; font-size: 14px;">
            {{ strtoupper(substr($usuario->nome, 0, 1) . substr($usuario->sobrenome, 0, 1)) }}
        </div>
    @endif
    </div> {{ $usuario->nome }} {{ $usuario->sobrenome }}

        </h2>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
            @csrf
        </form>
        <a class="btn-sair" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            Sair
        </a>
    </div>

    <div class="perfil-info">
        <p>
            <strong>Nome completo:</strong>

            <span class="editable" id="span-nome">{{ $usuario->nome }}</span>
            <input type="text" name="nome" id="input-nome" value="{{ $usuario->nome }}"
                   style="border: none; background: transparent; outline: none; font: inherit; padding: 0; margin: 0; display: none;"
                   oninput="ajustarLargura(this)">

            <span class="editable" id="span-sobrenome">{{ $usuario->sobrenome }}</span>
            <input type="text" name="sobrenome" id="input-sobrenome" value="{{ $usuario->sobrenome }}"
                   style="border: none; background: transparent; outline: none; font: inherit; padding: 0; margin: 0; display: none;"
                   oninput="ajustarLargura(this)">
        </p>

        <p><strong>Email:</strong> {{ $usuario->email }}</p>
        <p><strong>Membro desde:</strong> {{ $usuario->created_at->format('d/m/Y') }}</p>
    </div>

    <button id="editar-btn">✏️ Editar Perfil</button>
    <button id="salvar-btn" style="display:none;">💾 Salvar</button>
    <br>

    <form id="formEditar" method="POST" action="{{ route('perfil.atualizar') }}" enctype="multipart/form-data" style="display:none;">
        @csrf
        <input type="hidden" name="nome" id="form-nome">
        <input type="hidden" name="sobrenome" id="form-sobrenome">
        <br>
        <input type="password" name="novaSenha" placeholder="Nova Senha (opcional)"><br>
        <br>
        @if ($usuario->foto)
    <div class="foto-atual">
        <p><strong>Foto atual:</strong></p>
        <img src="{{ asset('img/fotos_perfil/' . $usuario->foto) }}" alt="Foto de perfil" style="width: 100px; height: 100px; object-fit: cover; border-radius: 50%;">
        <br>
        <label>
            <input type="checkbox" name="remover_foto"> Remover foto atual
        </label>
    </div>
@endif

<label>Foto de Perfil:</label>
<input type="file" name="foto">
    </form>
</div>

<div class="perfil-container">
    <div class="perfil-historico">
        <h3>📦 Histórico de Compras</h3>
        @forelse ($historico as $item)
        <div class="compra-card">
            <p><strong>Produto:</strong> {{ $item->produto->nome ?? 'Produto não encontrado' }}</p>
            <p><strong>Quantidade:</strong> {{ $item->quantidade }}</p>
            <p><strong>Forma de Pagamento:</strong> {{ $item->forma_pagamento }}</p>
            <p><strong>Data da Compra:</strong> {{ \Carbon\Carbon::parse($item->created_at)->format('d/m/Y') }}</p>
            <hr>
        </div>
        @empty
        <p>Você ainda não realizou nenhuma compra.</p>
        @endforelse
    </div>
</div>
</main>

<x-rodape ano="{{ date('Y') }}"></x-rodape>
@endsection

@push('scripts')
<script>
    const editarBtn = document.getElementById('editar-btn');
    const salvarBtn = document.getElementById('salvar-btn');

    editarBtn.addEventListener('click', () => {
        // Esconde os spans
        document.querySelectorAll('.editable').forEach(span => {
            span.style.display = 'none';
        });

        // Mostra os inputs e ajusta a largura
        document.querySelectorAll('input[type="text"]').forEach(input => {
            input.style.display = 'inline-block';
            ajustarLargura(input);
        });

        salvarBtn.style.display = 'inline-block';
        document.getElementById('formEditar').style.display = 'block';
        editarBtn.style.display = 'none';
    });

    salvarBtn.addEventListener('click', () => {
        document.getElementById('form-nome').value = document.getElementById('input-nome').value;
        document.getElementById('form-sobrenome').value = document.getElementById('input-sobrenome').value;
        document.getElementById('formEditar').submit();
    });

    function ajustarLargura(input) {
        const tempSpan = document.createElement('span');
        tempSpan.style.visibility = 'hidden';
        tempSpan.style.position = 'absolute';
        tempSpan.style.whiteSpace = 'pre';
        tempSpan.style.font = getComputedStyle(input).font;
        tempSpan.textContent = input.value || input.placeholder;
        document.body.appendChild(tempSpan);

        input.style.width = tempSpan.offsetWidth + 4 + 'px';
        document.body.removeChild(tempSpan);
    }
</script>
<x-footer></x-footer>
@endpush
