@extends('templates.base-template')

@section('header')
<x-header></x-header>
@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/css.css') }}">
@endpush

@section('content')
    <main>
    <!-- Conteúdo da Página Suporte -->
    <section class="container py-5">
        <h2 class="text-center mb-4">Central de Suporte</h2>
        <div class="row">
            <div class="col-md-6">
                <div class="card card-outline card-primary">
                    <div class="card-header text-center">
                        <h3 class="card-title">Entre em Contato</h3>
                    </div>
                    <div class="card-body">
                        <p class="card-text">
                            Se precisar de ajuda, entre em contato conosco pelos canais abaixo:
                        </p>
                        <ul class="list-unstyled">
                            <li><i class="fas fa-envelope me-2"></i> contato@papelariageral.com</li>
                            <li><i class="fas fa-phone me-2"></i> (11) 98765-4321</li>
                            <li><i class="fab fa-whatsapp me-2"></i> WhatsApp: (11) 98765-4321</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card card-outline card-success">
                    <div class="card-header text-center">
                        <h3 class="card-title">FAQ</h3>
                    </div>
                    <div class="card-body">
                        <p class="card-text">
                            Aqui estão algumas perguntas frequentes:
                        </p>
                        <ul class="list-unstyled">
                            <li><strong>Como rastrear meu pedido?</strong> Acesse sua conta e clique em "Meus Pedidos".</li>
                            <li><strong>Qual o prazo de entrega?</strong> O prazo varia de acordo com a região.</li>
                            <li><strong>Posso devolver um produto?</strong> Sim, dentro de 7 dias após o recebimento.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    </main>
<x-rodape ano="{{ date('Y') }}"></x-rodape>
@endsection

@push('scripts')
   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
   <x-footer></x-footer>
@endpush