import { API_BASE } from './state.js';

async function load_products_select() {
    const select = document.getElementById('movimento-produto');

    try {
        const response = await fetch(`${API_BASE}/products`);
        const data = await response.json();

        if (data.data) {
            let html = '<option value="">Selecione um produto</option>';
            data.data.forEach(product => {
                html += `<option value="${product.id}">${product.name}</option>`;
            });
            select.innerHTML = html;
        }
    } catch (err) {
        console.error('Erro ao carregar produtos:', err);
    }
}

async function save_movement(event) {
    event.preventDefault();

    const product_id = document.getElementById('movimento-produto').value;
    const type       = document.getElementById('movimento-tipo').value;
    const quantity   = parseInt(document.getElementById('movimento-quantidade').value);
    const reason     = document.getElementById('movimento-motivo').value;
    const note       = document.getElementById('movimento-observacao').value;

    const body = { product_id, type, quantity, reason, note };

    try {
        const response = await fetch(`${API_BASE}/movements`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(body),
        });

        if (response.ok) {
            alert('Movimento registrado!');
            document.getElementById('movimento-form').reset();
        } else {
            const err = await response.json();
            alert('Erro: ' + (err.error || 'Erro desconhecido'));
        }
    } catch (err) {
        console.error('Erro:', err);
        alert('Erro ao registrar movimento');
    }
}

function clear_movement_form() {
    document.getElementById('movimento-form').reset();
}

export { load_products_select, save_movement, clear_movement_form };
