<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/frontend/css/style.css">
    <link rel="stylesheet" href="/frontend/css/admin.css">
    <title>LufeStore - Painel Admin</title>
</head>
<body>
    <header>
        <img src="/frontend/img/lufestore-logo.png" alt="Logo LufeStore">

        <nav>
            <ul>
                <li><a href="/home">Home</a></li>
                <li><a href="/admin">Admin</a></li>
            </ul>
        </nav>
    </header>

    <main class="admin-container">
        <h1>Painel Administrativo</h1>

        <div class="admin-tabs">
            <button class="tab-btn active" data-tab="categorias">Categorias</button>
            <button class="tab-btn" data-tab="produtos">Produtos</button>
            <button class="tab-btn" data-tab="pedidos">Pedidos</button>
            <button class="tab-btn" data-tab="movimentos">Movimentos</button>
        </div>

<section id="categorias-section" class="admin-section active">
            <h2>Gerenciar Categorias</h2>
            
            <div class="form-container">
                <h3>Nova Categoria</h3>
                <form id="categoria-form">
                    <input type="hidden" id="categoria-id">
                    <div class="form-group">
                        <label for="categoria-nome">Nome:</label>
                        <input type="text" id="categoria-nome" placeholder="Ex: Informática" required>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn-primary">Salvar</button>
                        <button type="button" class="btn-secondary" id="categoria-cancelar">Cancelar</button>
                    </div>
                </form>
            </div>

            <div class="list-container">
                <h3>Lista de Categorias</h3>
                <div id="categorias-lista">
                    <p>Carregando...</p>
                </div>
            </div>
        </section>

        <section id="produtos-section" class="admin-section">
            <h2>Gerenciar Produtos</h2>
            
            <div class="form-container">
                <h3>Novo Produto</h3>
                <form id="produto-form">
                    <input type="hidden" id="produto-id">
                    <div class="form-group">
                        <label for="produto-nome">Nome:</label>
                        <input type="text" id="produto-nome" placeholder="Ex: Teclado USB" required>
                    </div>
                    <div class="form-group">
                        <label for="produto-categoria">Categoria:</label>
                        <select id="produto-categoria" required>
                            <option value="">Selecione uma categoria</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="produto-preco">Preço:</label>
                        <input type="number" id="produto-preco" step="0.01" min="0" placeholder="Ex: 19.90" required>
                    </div>
                    <div class="form-group">
                        <label for="produto-estoque">Estoque:</label>
                        <input type="number" id="produto-estoque" min="0" placeholder="Ex: 100" required>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn-primary">Salvar</button>
                        <button type="button" class="btn-secondary" id="produto-cancelar">Cancelar</button>
                    </div>
                </form>
            </div>

            <div class="list-container">
                <h3>Lista de Produtos</h3>
                <div id="produtos-lista">
                    <p>Carregando...</p>
                </div>
            </div>
        </section>

        <section id="pedidos-section" class="admin-section">
            <h2>Gerenciar Pedidos</h2>

            <div class="form-container" id="pedido-form-container" style="display:none">
                <h3 id="pedido-form-titulo">Editar Pedido</h3>
                <form id="pedido-form">
                    <input type="hidden" id="pedido-id">
                    <div class="form-group">
                        <h4>Itens do Pedido</h4>
                        <div id="pedido-itens"></div>
                        <button type="button" class="btn-secondary" id="pedido-adicionar-item">+ Adicionar Item</button>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn-primary">Salvar</button>
                        <button type="button" class="btn-secondary" id="pedido-cancelar">Cancelar</button>
                    </div>
                </form>
            </div>

            <div class="list-container">
                <h3>Lista de Pedidos</h3>
                <div id="pedidos-lista">
                    <p>Carregando...</p>
                </div>
            </div>
        </section>

        <section id="movimentos-section" class="admin-section">
            <h2>Movimentos de Estoque</h2>

            <div class="list-container">
                <div id="movimentos-lista">
                    <p>Carregando...</p>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <p>Desenvolvido por <a href="https://github.com/lufespi" target="_blank">Luis Fernando</a></p>
        <p>&copy; 2026 LufeStore. Todos os direitos reservados.</p>
    </footer>

    <script type="module" src="/frontend/js/admin/index.js"></script>
</body>
</html>