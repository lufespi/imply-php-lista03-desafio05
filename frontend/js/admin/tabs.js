import { loadCategories } from './categories.js';
import { loadProducts, loadCategoriesSelect } from './products.js';
import { loadOrders } from './orders.js';
import { loadMovements } from './movements.js';

function initTabs() {
    const tab_buttons = document.querySelectorAll('.tab-btn');

    tab_buttons.forEach(btn => {
        btn.addEventListener('click', () => {
            tab_buttons.forEach(b => b.classList.remove('active'));
            document.querySelectorAll('.admin-section').forEach(s => s.classList.remove('active'));

            btn.classList.add('active');
            const tab_name = btn.dataset.tab;
            document.getElementById(`${tab_name}-section`).classList.add('active');

            if (tab_name === 'categorias') {
                loadCategories();
            } else if (tab_name === 'produtos') {
                loadProducts();
                loadCategoriesSelect();
            } else if (tab_name === 'pedidos') {
                loadOrders();
            } else if (tab_name === 'movimentos') {
                loadMovements();
            }
        });
    });
}

export { initTabs };