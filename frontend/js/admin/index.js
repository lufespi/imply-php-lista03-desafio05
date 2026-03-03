import { init_tabs } from './tabs.js';
import { load_categories, save_category, edit_category, delete_category, clear_category_form } from './categories.js';
import { save_product, edit_product, delete_product, clear_product_form } from './products.js';
import { add_order_item, save_order, edit_order, delete_order, clear_order_form } from './orders.js';
import { save_movement, clear_movement_form } from './movements.js';

window.edit_category   = edit_category;
window.delete_category = delete_category;
window.edit_product    = edit_product;
window.delete_product  = delete_product;
window.edit_order      = edit_order;
window.delete_order    = delete_order;

document.addEventListener('DOMContentLoaded', () => {
    init_tabs();
    load_categories();

    document.getElementById('categoria-form').addEventListener('submit', save_category);
    document.getElementById('categoria-cancelar').addEventListener('click', clear_category_form);

    document.getElementById('produto-form').addEventListener('submit', save_product);
    document.getElementById('produto-cancelar').addEventListener('click', clear_product_form);

    document.getElementById('pedido-form').addEventListener('submit', save_order);
    document.getElementById('pedido-cancelar').addEventListener('click', clear_order_form);
    document.getElementById('pedido-adicionar-item').addEventListener('click', add_order_item);

    document.getElementById('movimento-form').addEventListener('submit', save_movement);
    document.getElementById('movimento-cancelar').addEventListener('click', clear_movement_form);
});
