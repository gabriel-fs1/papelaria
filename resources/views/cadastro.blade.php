@extends('templates.base-template')

@section('header')
<x-header></x-header>
@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/css.css') }}">
    
@endpush

@section('content')
<div class="container py-5" >
        <h2 class="text-center mb-4">Cadastre-se</h2>
        <form id="cadastroForm" action="{{ route('usuarios.store') }}" class="col-md-6 mx-auto" method="POST">
            @csrf
            <div class="mb-3">
                <label for="nome" class="form-label">Nome</label>
                <input type="text" class="form-control" name="nome" id="nome" required>
            </div>
            <div class="mb-3">
                <label for="sobrenome" class="form-label">Sobrenome</label>
                <input type="text" class="form-control" name="sobrenome" id="sobrenome" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">E-mail</label>
                <input type="email" class="form-control" name="email" id="email" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Senha</label>
                <input type="password" class="form-control" name="password" id="password" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Cadastrar</button>
        </form>
        <p class="text-center mt-3">
                    Já possui conta? <a href="{{ route('login') }}">Entre agora</a>
                </p>
        
    </div>

<x-rodape ano="{{ date('Y') }}"></x-rodape>
@endsection

@push('scripts')
   <x-footer></x-footer>
@endpush