import { initTabs } from './tabs.js';
import { loadCategories, saveCategory, editCategory, deleteCategory, clearCategoryForm } from './categories.js';
import { saveProduct, editProduct, deleteProduct, clearProductForm } from './products.js';
import { addOrderItem, saveOrder, editOrder, deleteOrder, clearOrderForm } from './orders.js';
import { loadMovements } from './movements.js';

window.editCategory   = editCategory;
window.deleteCategory = deleteCategory;
window.editProduct    = editProduct;
window.deleteProduct  = deleteProduct;
window.editOrder      = editOrder;
window.deleteOrder    = deleteOrder;

document.addEventListener('DOMContentLoaded', () => {
    initTabs();
    loadCategories();

    document.getElementById('categoria-form').addEventListener('submit', saveCategory);
    document.getElementById('categoria-cancelar').addEventListener('click', clearCategoryForm);

    document.getElementById('produto-form').addEventListener('submit', saveProduct);
    document.getElementById('produto-cancelar').addEventListener('click', clearProductForm);

    document.getElementById('pedido-form').addEventListener('submit', saveOrder);
    document.getElementById('pedido-cancelar').addEventListener('click', clearOrderForm);
    document.getElementById('pedido-adicionar-item').addEventListener('click', addOrderItem);

});