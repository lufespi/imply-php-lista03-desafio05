const API_BASE = '/api';

let cart = [];

async function loadProducts() {
    const products_list = document.getElementById('produtos-lista');

    try {
        const response = await fetch(`${API_BASE}/products`);

        if (!response.ok) throw new Error('Erro ao carregar produtos');

        const data = await response.json();

        if (!data.data || data.data.length === 0) {
            products_list.innerHTML = '<p>Nenhum produto disponível no momento.</p>';
            return;
        }

        let html = '<div class="produtos-grid">';
        data.data.forEach(product => {
            const out_of_stock = (product.stock || 0) <= 0;
            html += `
                <div class="product-card">
                    <h3>${product.name || 'Produto'}</h3>
                    <p class="product-price">R$ ${((product.price_in_cents || 0) / 100).toFixed(2)}</p>
                    <p class="product-stock">Estoque: ${product.stock || 0}</p>
                    <div class="product-purchase">
                        <input
                            type="number"
                            class="input-qty"
                            value="1"
                            min="1"
                            max="${product.stock || 1}"
                            data-id="${product.id}"
                            ${out_of_stock ? 'disabled' : ''}
                        >
                        <button
                            class="btn-buy"
                            data-id="${product.id}"
                            data-name="${product.name}"
                            data-price="${product.price_in_cents}"
                            data-stock="${product.stock || 0}"
                            ${out_of_stock ? 'disabled' : ''}
                        >${out_of_stock ? 'Sem estoque' : 'Adicionar ao Carrinho'}</button>
                    </div>
                </div>
            `;
        });
        html += '</div>';

        products_list.innerHTML = html;

        document.querySelectorAll('.btn-buy').forEach(btn => {
            btn.addEventListener('click', addToCart);
        });

    } catch (error) {
        console.error('Erro:', error);
        products_list.innerHTML = `
            <p>Erro ao carregar produtos.</p>
        `;
    }
}

function addToCart(event) {
    const btn = event.currentTarget;
    const id    = btn.dataset.id;
    const name  = btn.dataset.name;
    const price = parseInt(btn.dataset.price);
    const stock = parseInt(btn.dataset.stock);

    const input_quantity = document.querySelector(`.input-qty[data-id="${id}"]`);
    const quantity = parseInt(input_quantity ? input_quantity.value : 1) || 1;

    const existing_item = cart.find(i => i.id === id);

    if (existing_item) {
        const new_quantity = existing_item.quantity + quantity;
        if (new_quantity > stock) {
            alert(`Estoque insuficiente. Disponível: ${stock - existing_item.quantity}`);
            return;
        }
        existing_item.quantity = new_quantity;
    } else {
        if (quantity > stock) {
            alert(`Estoque insuficiente. Disponível: ${stock}`);
            return;
        }
        cart.push({ id, name, price_in_cents: price, stock, quantity: quantity });
    }

    if (input_quantity) input_quantity.value = 1;

    renderCart();
}

function renderCart() {
    const section    = document.getElementById('carrinho');
    const list_element  = document.getElementById('carrinho-itens');
    const total_element  = document.getElementById('carrinho-total-valor');

    if (cart.length === 0) {
        section.style.display = 'none';
        list_element.innerHTML = '';
        total_element.textContent = '0,00';
        return;
    }

    section.style.display = '';

    let total = 0;
    let html = '';

    cart.forEach(item => {
        const subtotal = item.price_in_cents * item.quantity;
        total += subtotal;
        html += `
            <div class="cart-item" data-id="${item.id}">
                <span class="cart-item-name">${item.name}</span>
                <span class="cart-item-price">R$ ${(item.price_in_cents / 100).toFixed(2)}</span>
                <div class="cart-item-qty">
                    <button class="btn-qty" onclick="changeQuantity('${item.id}', -1)">-</button>
                    <span>${item.quantity}</span>
                    <button class="btn-qty" onclick="changeQuantity('${item.id}', 1)">+</button>
                </div>
                <span class="cart-item-subtotal">R$ ${(subtotal / 100).toFixed(2)}</span>
                <button class="btn-remove" onclick="removeFromCart('${item.id}')">✕</button>
            </div>
        `;
    });

    list_element.innerHTML = html;
    total_element.textContent = (total / 100).toFixed(2).replace('.', ',');
}

function changeQuantity(id, delta) {
    const item = cart.find(i => i.id === id);
    if (!item) return;

    const new_quantity = item.quantity + delta;

    if (new_quantity <= 0) {
        removeFromCart(id);
        return;
    }

    if (new_quantity > item.stock) {
        alert(`Estoque máximo disponível: ${item.stock}`);
        return;
    }

    item.quantity = new_quantity;
    renderCart();
}

function removeFromCart(id) {
    cart = cart.filter(i => i.id !== id);
    renderCart();
}

function clearCart() {
    cart = [];
    renderCart();
}

async function checkout() {
    if (cart.length === 0) {
        alert('Seu carrinho está vazio.');
        return;
    }

    const items = cart.map(i => ({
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
            clearCart();
            loadProducts();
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
    loadProducts();

    document.getElementById('btn-comprar').addEventListener('click', checkout);
    document.getElementById('btn-limpar-carrinho').addEventListener('click', clearCart);
});