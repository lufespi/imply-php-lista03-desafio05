import { load_categories } from './categories.js';
import { load_products, load_categories_select } from './products.js';
import { load_orders } from './orders.js';
import { load_products_select } from './movements.js';

function init_tabs() {
    const tab_buttons = document.querySelectorAll('.tab-btn');

    tab_buttons.forEach(btn => {
        btn.addEventListener('click', () => {
            tab_buttons.forEach(b => b.classList.remove('active'));
            document.querySelectorAll('.admin-section').forEach(s => s.classList.remove('active'));

            btn.classList.add('active');
            const tab_name = btn.dataset.tab;
            document.getElementById(`${tab_name}-section`).classList.add('active');

            if (tab_name === 'categorias') {
                load_categories();
            } else if (tab_name === 'produtos') {
                load_products();
                load_categories_select();
            } else if (tab_name === 'pedidos') {
                load_orders();
            } else if (tab_name === 'movimentos') {
                load_products_select();
            }
        });
    });
}

export { init_tabs };
