const API_BASE = '/api';

let carrinho = [];

async function carregarProdutos() {
    const produtosLista = document.getElementById('produtos-lista');

    try {
        const response = await fetch(`${API_BASE}/products`);

        if (!response.ok) throw new Error('Erro ao carregar produtos');

        const data = await response.json();

        if (!data.data || data.data.length === 0) {
            produtosLista.innerHTML = '<p>Nenhum produto disponível no momento.</p>';
            return;
        }

        let html = '<div class="produtos-grid">';
        data.data.forEach(produto => {
            const semEstoque = (produto.stock || 0) <= 0;
            html += `
                <div class="product-card">
                    <h3>${produto.name || 'Produto'}</h3>
                    <p class="product-price">R$ ${((produto.price_in_cents || 0) / 100).toFixed(2)}</p>
                    <p class="product-stock">Estoque: ${produto.stock || 0}</p>
                    <div class="product-purchase">
                        <input
                            type="number"
                            class="input-qty"
                            value="1"
                            min="1"
                            max="${produto.stock || 1}"
                            data-id="${produto.id}"
                            ${semEstoque ? 'disabled' : ''}
                        >
                        <button
                            class="btn-buy"
                            data-id="${produto.id}"
                            data-name="${produto.name}"
                            data-price="${produto.price_in_cents}"
                            data-stock="${produto.stock || 0}"
                            ${semEstoque ? 'disabled' : ''}
                        >${semEstoque ? 'Sem estoque' : 'Adicionar ao Carrinho'}</button>
                    </div>
                </div>
            `;
        });
        html += '</div>';

        produtosLista.innerHTML = html;

        document.querySelectorAll('.btn-buy').forEach(btn => {
            btn.addEventListener('click', adicionarAoCarrinho);
        });

    } catch (error) {
        console.error('Erro:', error);
        produtosLista.innerHTML = `
            <p>Erro ao carregar produtos. Por favor, tente novamente mais tarde.</p>
        `;
    }
}

function adicionarAoCarrinho(event) {
    const btn = event.currentTarget;
    const id    = btn.dataset.id;
    const name  = btn.dataset.name;
    const price = parseInt(btn.dataset.price);
    const stock = parseInt(btn.dataset.stock);

    const inputQtd = document.querySelector(`.input-qty[data-id="${id}"]`);
    const quantidade = parseInt(inputQtd ? inputQtd.value : 1) || 1;

    const existente = carrinho.find(i => i.id === id);

    if (existente) {
        const novaQtd = existente.quantity + quantidade;
        if (novaQtd > stock) {
            alert(`Estoque insuficiente. Disponível: ${stock - existente.quantity}`);
            return;
        }
        existente.quantity = novaQtd;
    } else {
        if (quantidade > stock) {
            alert(`Estoque insuficiente. Disponível: ${stock}`);
            return;
        }
        carrinho.push({ id, name, price_in_cents: price, stock, quantity: quantidade });
    }

    if (inputQtd) inputQtd.value = 1;

    renderCarrinho();
}

function renderCarrinho() {
    const secao    = document.getElementById('carrinho');
    const listaEl  = document.getElementById('carrinho-itens');
    const totalEl  = document.getElementById('carrinho-total-valor');

    if (carrinho.length === 0) {
        secao.style.display = 'none';
        listaEl.innerHTML = '';
        totalEl.textContent = '0,00';
        return;
    }

    secao.style.display = '';

    let total = 0;
    let html = '';

    carrinho.forEach(item => {
        const subtotal = item.price_in_cents * item.quantity;
        total += subtotal;
        html += `
            <div class="cart-item" data-id="${item.id}">
                <span class="cart-item-name">${item.name}</span>
                <span class="cart-item-price">R$ ${(item.price_in_cents / 100).toFixed(2)}</span>
                <div class="cart-item-qty">
                    <button class="btn-qty" onclick="alterarQtd('${item.id}', -1)">-</button>
                    <span>${item.quantity}</span>
                    <button class="btn-qty" onclick="alterarQtd('${item.id}', 1)">+</button>
                </div>
                <span class="cart-item-subtotal">R$ ${(subtotal / 100).toFixed(2)}</span>
                <button class="btn-remove" onclick="removerDoCarrinho('${item.id}')">✕</button>
            </div>
        `;
    });

    listaEl.innerHTML = html;
    totalEl.textContent = (total / 100).toFixed(2).replace('.', ',');
}

function alterarQtd(id, delta) {
    const item = carrinho.find(i => i.id === id);
    if (!item) return;

    const novaQtd = item.quantity + delta;

    if (novaQtd <= 0) {
        removerDoCarrinho(id);
        return;
    }

    if (novaQtd > item.stock) {
        alert(`Estoque máximo disponível: ${item.stock}`);
        return;
    }

    item.quantity = novaQtd;
    renderCarrinho();
}

function removerDoCarrinho(id) {
    carrinho = carrinho.filter(i => i.id !== id);
    renderCarrinho();
}

function limparCarrinho() {
    carrinho = [];
    renderCarrinho();
}

async function comprar() {
    if (carrinho.length === 0) {
        alert('Seu carrinho está vazio.');
        return;
    }

    const items = carrinho.map(i => ({
        product_id: i.id,
        quantity: i.quantity
    }));

    try {
        const response = await fetch(`${API_BASE}/orders`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ items })
        });

        if (response.ok) {
            alert('Pedido realizado com sucesso!');
            limparCarrinho();
            carregarProdutos();
        } else {
            const error = await response.json();
            alert('Erro ao realizar pedido: ' + (error.error || 'Erro desconhecido'));
        }
    } catch (error) {
        console.error('Erro:', error);
        alert('Erro ao conectar com o servidor.');
    }
}

document.addEventListener('DOMContentLoaded', () => {
    carregarProdutos();

    document.getElementById('btn-buy').addEventListener('click', comprar);
    document.getElementById('btn-limpar-carrinho').addEventListener('click', limparCarrinho);
});
