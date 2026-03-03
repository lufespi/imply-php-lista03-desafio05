import { API_BASE, state } from './state.js';

async function load_products() {
    const list = document.getElementById('produtos-lista');
    list.innerHTML = '<p>Carregando...</p>';

    try {
        const response = await fetch(`${API_BASE}/products`);
        const data = await response.json();

        if (!data.data || data.data.length === 0) {
            list.innerHTML = '<p>Nenhum produto cadastrado.</p>';
            return;
        }

        state.products = data.data;

        let html = '';
        state.products.forEach(product => {
            html += `
                <div class="item-card">
                    <div class="item-info">
                        <h4>${product.name}</h4>
                        <p>Preço: R$ ${((product.price_in_cents || 0) / 100).toFixed(2)} | Estoque: ${product.stock || 0}</p>
                    </div>
                    <div class="item-actions">
                        <button class="btn-primary" onclick="edit_product('${product.id}')">Editar</button>
                        <button class="btn-danger" onclick="delete_product('${product.id}')">Excluir</button>
                    </div>
                </div>
            `;
        });

        list.innerHTML = html;
    } catch (err) {
        console.error('Erro:', err);
        list.innerHTML = '<p>Erro ao carregar produtos.</p>';
    }
}

async function load_categories_select() {
    const select = document.getElementById('produto-categoria');

    try {
        const response = await fetch(`${API_BASE}/categories`);
        const data = await response.json();

        if (data.data) {
            let html = '<option value="">Selecione uma categoria</option>';
            data.data.forEach(category => {
                html += `<option value="${category.id}">${category.name}</option>`;
            });
            select.innerHTML = html;
        }
    } catch (err) {
        console.error('Erro ao carregar categorias:', err);
    }
}

async function save_product(event) {
    event.preventDefault();

    const id          = document.getElementById('produto-id').value;
    const name        = document.getElementById('produto-nome').value;
    const category_id = document.getElementById('produto-categoria').value;
    const price       = parseFloat(document.getElementById('produto-preco').value);
    const stock       = parseInt(document.getElementById('produto-estoque').value);

    const body = {
        name,
        category_id,
        price_in_cents: Math.round(price * 100),
        stock,
    };

    if (id) body.id = id;

    try {
        const method = id ? 'PUT' : 'POST';
        const response = await fetch(`${API_BASE}/products`, {
            method,
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(body),
        });

        if (response.ok) {
            alert(id ? 'Produto atualizado!' : 'Produto criado!');
            clear_product_form();
            load_products();
        } else {
            const err = await response.json();
            alert('Erro: ' + (err.error || 'Erro desconhecido'));
        }
    } catch (err) {
        console.error('Erro:', err);
        alert('Erro ao salvar produto');
    }
}

function edit_product(id) {
    const product = state.products.find(p => p.id === id);
    if (!product) return;

    document.getElementById('produto-id').value        = product.id;
    document.getElementById('produto-nome').value      = product.name;
    document.getElementById('produto-categoria').value = product.category_id;
    document.getElementById('produto-preco').value     = (product.price_in_cents / 100).toFixed(2);
    document.getElementById('produto-estoque').value   = product.stock;

    window.scrollTo({ top: 0, behavior: 'smooth' });
}

async function delete_product(id) {
    if (!confirm('Deseja realmente excluir este produto?')) return;

    try {
        const response = await fetch(`${API_BASE}/products`, {
            method: 'DELETE',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id }),
        });

        if (response.ok) {
            alert('Produto excluído!');
            load_products();
        } else {
            const err = await response.json();
            alert('Erro: ' + (err.error || 'Erro desconhecido'));
        }
    } catch (err) {
        console.error('Erro:', err);
        alert('Erro ao excluir produto');
    }
}

function clear_product_form() {
    document.getElementById('produto-form').reset();
    document.getElementById('produto-id').value = '';
}

export { load_products, load_categories_select, save_product, edit_product, delete_product, clear_product_form };
