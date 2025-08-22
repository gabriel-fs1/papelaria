@extends('templates.base-template')

@section('header')
<x-header></x-header>
@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/css.css') }}">
    
@endpush

@section('content')
    <main>
    <div class="container py-5">
        <h2 class="text-center mb-4">Entrar</h2>
        <form id="loginForm" class="col-md-6 mx-auto" method="POST" action="{{ route('login') }}">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label">E-mail</label>
                <input type="email" class="form-control" name="email" id="email" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Senha</label>
                <input type="password" class="form-control" name="password" id="password" required>
            </div>
            <button type="submit" class="btn btn-primary w-100" >Entrar</button>
        </form>
        <p class="text-center mt-3">
                    Não possui conta? <a href="{{ route('cadastro') }}">Cadastre-se aqui</a>
                </p>
    </div>
    </main>

<x-rodape ano="{{ date('Y') }}"></x-rodape>
@endsection

@push('scripts')
   <x-footer></x-footer>
@endpush