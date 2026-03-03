import { API_BASE, state } from './state.js';
import { load_products } from './products.js';

async function load_orders() {
    const list = document.getElementById('pedidos-lista');
    list.innerHTML = '<p>Carregando...</p>';

    if (state.products.length === 0) await load_products();

    try {
        const response = await fetch(`${API_BASE}/orders`);
        const data = await response.json();

        if (!data.data || data.data.length === 0) {
            list.innerHTML = '<p>Nenhum pedido cadastrado.</p>';
            return;
        }

        let html = '';
        data.data.forEach(order => {
            const total       = ((order.total || 0) / 100).toFixed(2);
            const items_count = order.items ? order.items.length : 0;
            html += `
                <div class="item-card">
                    <div class="item-info">
                        <h4>Pedido #${order.id}</h4>
                        <p>Data: ${order.date_time || 'N/A'}</p>
                        <p>Itens: ${items_count} | Total: R$ ${total}</p>
                    </div>
                    <div class="item-actions">
                        <button class="btn-primary" onclick="edit_order('${order.id}')">Editar</button>
                        <button class="btn-danger" onclick="delete_order('${order.id}')">Excluir</button>
                    </div>
                </div>
            `;
        });

        list.innerHTML = html;
    } catch (err) {
        console.error('Erro:', err);
        list.innerHTML = '<p>Erro ao carregar pedidos.</p>';
    }
}

function create_item_row(product_id = '', quantity = 1) {
    const options = state.products
        .map(p => `<option value="${p.id}" ${p.id === product_id ? 'selected' : ''}>${p.name}</option>`)
        .join('');

    const row = document.createElement('div');
    row.className = 'order-item-row';
    row.style.cssText = 'display:flex;gap:8px;align-items:center;margin-bottom:8px;';
    row.innerHTML = `
        <select required style="flex:2">
            <option value="">Selecione o produto</option>
            ${options}
        </select>
        <input type="number" min="1" value="${quantity}" required placeholder="Qtd" style="flex:1">
        <button type="button" onclick="this.parentElement.remove()" class="btn-danger">✕</button>
    `;
    return row;
}

function add_order_item() {
    document.getElementById('pedido-itens').appendChild(create_item_row());
}

async function save_order(event) {
    event.preventDefault();

    const id = document.getElementById('pedido-id').value;
    if (!id) {
        alert('Selecione um pedido para editar.');
        return;
    }

    const rows = document.querySelectorAll('#pedido-itens .order-item-row');
    if (rows.length === 0) {
        alert('Adicione ao menos um item ao pedido.');
        return;
    }

    const items = [];
    for (const row of rows) {
        const product_id = row.querySelector('select').value;
        const quantity   = parseInt(row.querySelector('input').value);
        if (!product_id || !quantity || quantity < 1) {
            alert('Preencha produto e quantidade em todos os itens.');
            return;
        }
        items.push({ product_id, quantity });
    }

    try {
        const response = await fetch(`${API_BASE}/orders`, {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id, items }),
        });

        if (response.ok) {
            alert('Pedido atualizado!');
            clear_order_form();
            load_orders();
        } else {
            const err = await response.json();
            alert('Erro: ' + (err.error || 'Erro desconhecido'));
        }
    } catch (err) {
        console.error('Erro:', err);
        alert('Erro ao salvar pedido');
    }
}

async function edit_order(id) {
    try {
        const response = await fetch(`${API_BASE}/orders?id=${id}`);
        const order    = await response.json();

        document.getElementById('pedido-form-container').style.display = '';
        document.getElementById('pedido-id').value                     = order.id;
        document.getElementById('pedido-form-titulo').textContent      = `Editar Pedido #${order.id}`;

        const container = document.getElementById('pedido-itens');
        container.innerHTML = '';
        (order.items || []).forEach(item => {
            container.appendChild(create_item_row(item.product_id, item.quantity));
        });

        window.scrollTo({ top: 0, behavior: 'smooth' });
    } catch (err) {
        console.error('Erro:', err);
        alert('Erro ao carregar pedido');
    }
}

async function delete_order(id) {
    if (!confirm('Deseja realmente excluir este pedido? O estoque será reestabelecido.')) return;

    try {
        const response = await fetch(`${API_BASE}/orders`, {
            method: 'DELETE',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id }),
        });

        if (response.ok) {
            alert('Pedido excluído!');
            clear_order_form();
            load_orders();
        } else {
            const err = await response.json();
            alert('Erro: ' + (err.error || 'Erro desconhecido'));
        }
    } catch (err) {
        console.error('Erro:', err);
        alert('Erro ao excluir pedido');
    }
}

function clear_order_form() {
    document.getElementById('pedido-form').reset();
    document.getElementById('pedido-id').value                = '';
    document.getElementById('pedido-form-titulo').textContent = 'Editar Pedido';
    document.getElementById('pedido-itens').innerHTML         = '';
    document.getElementById('pedido-form-container').style.display = 'none';
}

export { load_orders, create_item_row, add_order_item, save_order, edit_order, delete_order, clear_order_form };
