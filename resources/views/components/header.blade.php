
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Papelaria Geral</title>
   
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&display=swap" rel="stylesheet">
 
    
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light custom-navbar">
  <div class="container-fluid">
    
    <!-- LOGO -->
    <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}" style="text-decoration: none;">
  <img id="logo" src="{{asset('img/logo.png')}}" alt="Papelaria Geral" style="height: 50px; object-fit: contain;">
  <span style="font-family: 'Pacifico', cursive; font-size: 1.6rem; color: #333;">Papelaria Geral</span>
</a>

    <!-- Botão Hamburger -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Itens colapsáveis -->
    <div class="collapse navbar-collapse justify-content-end" id="navbarNavDropdown">
      <ul class="navbar-nav me-3">
    <li class="nav-item">
        <a class="nav-link active" href="{{ route('home') }}">Home</a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('suporte') }}">Suporte</a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('sobre-nos') }}">Sobre Nós</a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('registrar-produto') }}">Cadastrar Produto</a>
    </li>
</ul>

      <!-- Barra de Pesquisa -->
      <form class="d-flex me-3 mt-2 mt-lg-0" id="pesquisaForm">
        <input class="form-control me-2" type="search" placeholder="Pesquisar produtos..." id="pesquisaInput">
        <button class="btn btn-outline-primary" type="submit">
          <i class="fas fa-search"></i>
        </button>
      </form>

      <!-- Ícone do Carrinho -->
      <div class="dropdown" >
        <a href="#" class="text-decoration-none me-3" data-bs-toggle="dropdown">
          <i class="fas fa-shopping-cart fa-lg"></i>
          <span id="quantidadeCarrinho" class="badge bg-danger rounded-pill">0</span>
        </a>
        <div class="dropdown-menu dropdown-menu-end p-3" style="width: 300px;">
          <h6 class="mb-3">Carrinho</h6>
          <div id="carrinho-container"></div>
          <hr>
          <div class="col-md-6 mb-3">
            <label for="tipoPagamento" class="form-label">Tipo de Pagamento:</label>
            <select id="tipoPagamento" class="form-select">
                <option value="">Tipo de pagamento</option>
                <option value="PIX">PIX</option>
                <option value="Debito">Débito</option>
                <option value="Credito">Crédito</option>
                <option value="Boleto">Boleto</option>
            </select>
        </div>
          <p class="fw-bold">Total: R$ <span id="totalCarrinho">0.00</span></p>
          <button class="btn btn-primary w-100" onclick="Carrinho.finalizarCompra(document.getElementById('tipoPagamento').value)">Finalizar Compra</button>

        </div>
      </div>


          

@php
    $usuario = Auth::user();
@endphp

@if ($usuario)
    <a href="{{ route('perfil') }}" class="ms-2">
        @if ($usuario->foto)
            <img src="{{ asset('img/fotos_perfil/' . $usuario->foto) }}" 
                 alt="foto" 
                 style="width:32px; height:32px; border-radius:50%; object-fit:cover;">
        @else
            @php
                $iniciais = strtoupper(mb_substr($usuario->nome, 0, 1) . mb_substr($usuario->sobrenome, 0, 1));
            @endphp
            <div style="width: 32px; height: 32px; background: #3498db; color: white; font-weight: bold; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 14px;">
                {{ $iniciais }}
            </div>
        @endif
    </a>
@else
    <a href="{{ route('login') }}">
        <i class="fas fa-user-circle fa-lg text-info"></i>
    </a>
@endif

        
        </div>
    </div>
</nav>