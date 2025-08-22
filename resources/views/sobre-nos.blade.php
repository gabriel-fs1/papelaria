@extends('templates.base-template')

@section('header')
<x-header></x-header>
@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/css.css') }}">
@endpush

@section('content')
<!-- Conteúdo da Página Sobre Nós -->
     <main>
    <section class="container py-5">
        <h2 class="text-center mb-4">Nossa Localização</h2>
        <div class="row">
            <div class="col-md-6">
                <h3>Onde Estamos?</h3>
                <p>
                    A Papelaria Geral está localizada no coração da cidade, pronta para atender você!
                </p>
                <p>
                    <strong>Endereço:</strong> Rua das Letras, 123 - Centro, São Paulo - SP
                </p>
                <p>
                    <strong>Horário de Funcionamento:</strong> Segunda a Sexta, das 8h às 18h
                </p>
            </div>
            <div class="col-md-6">
                <!-- Mapa do Google Maps -->
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3657.721170865391!2d-46.65422732495954!3d-23.55881997965864!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x94ce59c8da0aae41%3A0xd2ff9d33802b445b!2sAv.%20Paulista%2C%20S%C3%A3o%20Paulo%20-%20SP!5e0!3m2!1sen!2sbr!4v1698765432109!5m2!1sen!2sbr"
                    width="100%"
                    height="300"
                    style="border:0;"
                    allowfullscreen=""
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        </div>
    </section>
    </main>
<x-rodape ano="{{ date('Y') }}"></x-rodape>
@endsection

@push('scripts')
   <x-footer></x-footer>
@endpush