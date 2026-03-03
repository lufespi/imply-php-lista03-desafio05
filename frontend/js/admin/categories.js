import { API_BASE, state } from './state.js';

async function load_categories() {
    const list = document.getElementById('categorias-lista');
    list.innerHTML = '<p>Carregando...</p>';

    try {
        const response = await fetch(`${API_BASE}/categories`);
        const data = await response.json();

        if (!data.data || data.data.length === 0) {
            list.innerHTML = '<p>Nenhuma categoria cadastrada.</p>';
            return;
        }

        state.categories = data.data;

        let html = '';
        state.categories.forEach(category => {
            html += `
                <div class="item-card">
                    <div class="item-info">
                        <h4>${category.name}</h4>
                    </div>
                    <div class="item-actions">
                        <button class="btn-primary" onclick="edit_category('${category.id}')">Editar</button>
                        <button class="btn-danger" onclick="delete_category('${category.id}')">Excluir</button>
                    </div>
                </div>
            `;
        });

        list.innerHTML = html;
    } catch (err) {
        console.error('Erro:', err);
        list.innerHTML = '<p>Erro ao carregar categorias.</p>';
    }
}

async function save_category(event) {
    event.preventDefault();

    const id   = document.getElementById('categoria-id').value;
    const name = document.getElementById('categoria-nome').value;

    const body = { name };
    if (id) body.id = parseInt(id);

    try {
        const method = id ? 'PUT' : 'POST';
        const response = await fetch(`${API_BASE}/categories`, {
            method,
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(body),
        });

        if (response.ok) {
            alert(id ? 'Categoria atualizada!' : 'Categoria criada!');
            clear_category_form();
            load_categories();
        } else {
            const err = await response.json();
            alert('Erro: ' + (err.error || 'Erro desconhecido'));
        }
    } catch (err) {
        console.error('Erro:', err);
        alert('Erro ao salvar categoria');
    }
}

function edit_category(id) {
    const category = state.categories.find(c => c.id === id);
    if (!category) return;

    document.getElementById('categoria-id').value   = category.id;
    document.getElementById('categoria-nome').value = category.name;

    window.scrollTo({ top: 0, behavior: 'smooth' });
}

async function delete_category(id) {
    if (!confirm('Deseja realmente excluir esta categoria?')) return;

    try {
        const response = await fetch(`${API_BASE}/categories`, {
            method: 'DELETE',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id }),
        });

        if (response.ok) {
            alert('Categoria excluída!');
            clear_category_form();
            load_categories();
        } else {
            const err = await response.json();
            alert('Erro: ' + (err.error || 'Erro desconhecido'));
        }
    } catch (err) {
        console.error('Erro:', err);
        alert('Erro ao excluir categoria');
    }
}

function clear_category_form() {
    document.getElementById('categoria-form').reset();
    document.getElementById('categoria-id').value = '';
}

export { load_categories, save_category, edit_category, delete_category, clear_category_form };
