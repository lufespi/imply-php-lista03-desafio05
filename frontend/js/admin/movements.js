import { API_BASE } from './state.js';

const TYPE_LABELS   = { entrada: 'Entrada', saida: 'Saída' };
const REASON_LABELS = { venda: 'Venda', reajuste: 'Reajuste', reposicao: 'Reposição' };

export async function loadMovements() {
    const container = document.getElementById('movimentos-lista');

    try {
        const response       = await fetch(`${API_BASE}/movements`);
        const movement_data  = await response.json();

        const movements = movement_data.data ?? [];

        if (movements.length === 0) {
            container.innerHTML = '<p>Nenhum movimento registrado.</p>';
            return;
        }

        const rows = movements.map(m => {
            const type_label   = TYPE_LABELS[m.type]    ?? m.type;
            const reason_label = REASON_LABELS[m.reason] ?? m.reason;
            const product_name = m.product_name ?? m.product_id;
            const badge_class  = m.type === 'entrada' ? 'badge-entrada' : 'badge-saida';
            const order_cell   = m.order_id
                ? `<span class="order-ref">${m.order_id}</span>`
                : '<span class="text-muted">—</span>';

            return `
                <tr>
                    <td>${m.moved_at}</td>
                    <td>${product_name}</td>
                    <td><span class="badge ${badge_class}">${type_label}</span></td>
                    <td>${m.quantity}</td>
                    <td>${reason_label}</td>
                    <td>${order_cell}</td>
                </tr>`;
        }).join('');

        container.innerHTML = `
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Data/Hora</th>
                        <th>Produto</th>
                        <th>Tipo</th>
                        <th>Qtd</th>
                        <th>Motivo</th>
                        <th>Pedido</th>
                    </tr>
                </thead>
                <tbody>${rows}</tbody>
            </table>`;
    } catch (err) {
        console.error('Erro ao carregar movimentos:', err);
        container.innerHTML = '<p>Erro ao carregar movimentos.</p>';
    }
}