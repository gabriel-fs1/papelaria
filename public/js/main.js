// carrinho.js

const Carrinho = {
    chave: 'carrinho_papelaria',

    obterCarrinho() {
        return JSON.parse(localStorage.getItem(this.chave)) || [];
    },

    salvarCarrinho(carrinho) {
        localStorage.setItem(this.chave, JSON.stringify(carrinho));
    },

    adicionarProduto(produto) {
        const carrinho = this.obterCarrinho();
        const existente = carrinho.find(item => item.id === produto.id);

        if (existente) {
            existente.quantidade += 1;
        } else {
            carrinho.push({ ...produto, quantidade: 1 });
        }

        this.salvarCarrinho(carrinho);
        this.renderizarCarrinho();
    },

    removerProduto(id) {
        let carrinho = this.obterCarrinho();
        const index = carrinho.findIndex(item => item.id === id);

        if (index !== -1) {
            if (carrinho[index].quantidade > 1) {
                carrinho[index].quantidade -= 1;
            } else {
                carrinho.splice(index, 1);
            }
            this.salvarCarrinho(carrinho);
            this.renderizarCarrinho();
        }
    },

    limparCarrinho() {
        localStorage.removeItem(this.chave);
        this.renderizarCarrinho();
    },

    renderizarCarrinho: () => {
    const container = document.getElementById('carrinho-container');
    const totalSpan = document.getElementById('totalCarrinho');
    const badge = document.getElementById('quantidadeCarrinho');

    if (!container) return;

    const carrinho = Carrinho.obterCarrinho();

    if (carrinho.length === 0) {
        container.innerHTML = '<p>Carrinho vazio.</p>';
        if (totalSpan) totalSpan.textContent = '0.00';
        if (badge) badge.textContent = '0';
        return;
    }

    let html = '<ul class="list-group mb-3">';
    let total = 0;
    let totalQtd = 0;

    carrinho.forEach(item => {
        const subtotal = item.preco * item.quantidade;
        total += subtotal;
        totalQtd += item.quantidade;

        html += `
            <li class="list-group-item d-flex justify-content-between align-items-center">
                ${item.nome} - R$ ${item.preco.toFixed(2)} x ${item.quantidade}
                <button class="btn btn-sm btn-danger" onclick="Carrinho.removerProduto(${item.id})">Remover</button>
            </li>
        `;
    });

    html += '</ul>';
    container.innerHTML = html;

    if (totalSpan) totalSpan.textContent = total.toFixed(2);
    if (badge) badge.textContent = totalQtd;
},

    finalizarCompra(tipoPagamento) {
        const carrinho = this.obterCarrinho();
        if (carrinho.length === 0) {
            alert("Carrinho vazio!");
            return;
        }

        const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        fetch('/carrinho/finalizar', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': token
            },
            body: JSON.stringify({
                itens: carrinho,
                tipo_pagamento: tipoPagamento
            })
        })
        .then(response => {
            if (!response.ok) throw new Error("Erro ao finalizar compra");
            return response.json();
        })
        .then(data => {
            alert("Compra finalizada com sucesso!");
            this.limparCarrinho();
        })
        .catch(error => {
            console.error("Erro:", error);
            alert("Erro ao finalizar compra");
        });
    }
};
