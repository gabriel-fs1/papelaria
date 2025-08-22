let produtos = [];

async function carregarProdutos() {
    try {
        const response = await fetch('api/produtos');
        if (!response.ok) {
            throw new Error(`Erro HTTP: ${response.status}`);
        }

        produtos = await response.json();

        if (!Array.isArray(produtos)) {
            console.error("Os dados recebidos não são um array válido.");
            return;
        }

        gerarCardsProdutos(produtos); // OK! Chama aqui depois que os produtos foram carregados
    } catch (error) {
        console.error('Erro:', error);
        alert('Erro ao carregar produtos. Verifique o console para mais detalhes.');
    }
}

function gerarCardsProdutos(produtos) {
    const container = document.querySelector(".row");
    container.innerHTML = "";

    produtos.forEach(produto => {
        const card = `
            <div class="col-md-4 mb-4">
                <div class="card card-outline card-primary">
                    <div class="card-header text-center">
                        <h3 class="card-title">${produto.nome}</h3>
                    </div>
                    <div class="card-body">
                        <a href="/produtos/${produto.id}">
                            <img src="${produto.imagem}" alt="Imagem do Produto" style="max-width: 100%;">
                        </a>
                        <p class="card-text mt-3">${produto.descricao}</p>
                        <p class="card-text text-success fw-bold">R$ ${parseFloat(produto.preco).toFixed(2)}</p>
                        <button class="btn btn-warning w-100" data-id="${produto.id}">Adicionar ao Carrinho</button>
                    </div>
                </div>
            </div>
        `;
        container.insertAdjacentHTML("beforeend", card);
    });

    // Associar eventos aos botões com os dados reais do produto
    document.querySelectorAll('.btn-warning').forEach(botao => {
        botao.addEventListener('click', () => {
            const id = parseInt(botao.dataset.id);
            const produto = produtos.find(p => p.id === id);

            if (produto) {
                // Envia apenas os campos que o carrinho precisa
                Carrinho.adicionarProduto({
                    id: produto.id,
                    nome: produto.nome,
                    preco: parseFloat(produto.preco)
                });
            }
        });
    });
}


function filtrarProdutos() {
    const categoriaSelecionada = document.getElementById("filtroCategoria").value;
    const precoSelecionado = document.getElementById("filtroPreco").value;

    let precoMin = 0, precoMax = Infinity;
    if (precoSelecionado) {
        const [min, max] = precoSelecionado.split("-").map(Number);
        precoMin = min;
        precoMax = max;
    }

    const produtosFiltrados = produtos.filter(produto => {
        const categoriaMatch = !categoriaSelecionada || produto.categoria === categoriaSelecionada;
        const precoMatch = produto.preco >= precoMin && produto.preco <= precoMax;
        return categoriaMatch && precoMatch;
    });

    gerarCardsProdutos(produtosFiltrados);
}

function pesquisarProdutos() {
    const termoPesquisa = document.getElementById("pesquisaInput").value.toLowerCase();

    const produtosFiltrados = produtos.filter(produto => {
        const nomeMatch = produto.nome.toLowerCase().includes(termoPesquisa);
        const descricaoMatch = produto.descricao.toLowerCase().includes(termoPesquisa);
        return nomeMatch || descricaoMatch;
    });

    gerarCardsProdutos(produtosFiltrados);
}

document.addEventListener("DOMContentLoaded", function () {
    console.log("Script carregado. Verificando se é a página inicial...");
    
    const ehIndex = window.location.pathname.includes("index.php") ||
                    window.location.pathname === "/" ||
                    window.location.pathname.includes("home");

    if (ehIndex) {
        carregarProdutos(); 
    }

    // Filtros
    document.getElementById("filtroCategoria")?.addEventListener("change", filtrarProdutos);
    document.getElementById("filtroPreco")?.addEventListener("change", filtrarProdutos);

    // Limpar Filtros
    document.getElementById("limparFiltros")?.addEventListener("click", function () {
        document.getElementById("filtroCategoria").value = "";
        document.getElementById("filtroPreco").value = "";
        gerarCardsProdutos(produtos);
    });

    // Barra de Pesquisa
    document.getElementById("pesquisaForm")?.addEventListener("submit", function (e) {
        e.preventDefault();
        pesquisarProdutos();
    });
});
