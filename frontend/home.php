<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/frontend/css/style.css">
    <title>LufeStore - Home</title>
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

    <main>
        <section id="home-banner">
            <h1>Bem-vindo à LufeStore</h1>
            <p>Sua loja online de confiança</p>
        </section>

        <section id="produtos">
            <h2>Produtos Disponíveis</h2>
            <div id="produtos-lista">
                <p>Produtos</p>
            </div>
        </section>

        <section id="carrinho" style="display:none">
            <h2>Carrinho</h2>
            <div id="carrinho-itens"></div>
            <div id="carrinho-rodape">
                <p class="cart-total">Total: <strong>R$ <span id="carrinho-total-valor">0,00</span></strong></p>
                <div class="cart-actions">
                    <button id="btn-limpar-carrinho" class="btn-secondary">Limpar Carrinho</button>
                    <button id="btn-comprar" class="btn-checkout">Comprar</button>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <p>Desenvolvido por <a href="https://github.com/lufespi" target="_blank">Luis Fernando</a></p>
        <p>&copy; 2026 LufeStore. Todos os direitos reservados.</p>
    </footer>

    <script src="/frontend/js/home.js"></script>
</body>
</html>
