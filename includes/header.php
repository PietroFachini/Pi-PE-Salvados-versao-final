<?php
// Cabeçalho comum a todas as páginas.
require_once __DIR__ . '/auth.php';
$base = $base ?? '';
$flash = flash_get();
?>
<header>
    <a href="<?= $base ?>index.php" id="a_logo">
        <img src="<?= $base ?>img/top_imagem.png" alt="Logo" id="logo">
    </a>

    <form action="<?= $base ?>index.php" method="get" class="search-box">
        <input type="text" name="q" placeholder="O que você está buscando?" autocomplete="off" class="search-input" id="busca" value="<?= h($_GET['q'] ?? '') ?>">
        <button type="submit" class="search-button">🔍</button>
        <ul id="sugestoes"></ul>
    </form>

    <a href="<?= $base ?>cart/cart.php" id="a_carrinho">
        <img src="<?= $base ?>img/png-transparent-shopping-cart-icon-shopping-cart-black-design-trade-thumbnail-removebg-preview.png" alt="Carrinho" id="carrinho">
    </a>

    <a href="<?= $base ?>login/login.php" id="a_usuario">
        <img src="<?= $base ?>img/456348.png" alt="Usuário" id="usuario">
    </a>

    <?php if (esta_logado()): ?>
        <span id="saudacao">
            Olá, <?= h($_SESSION['nome']) ?><br>
            <a href="<?= $base ?>login/logout.php">Sair</a>
        </span>
    <?php endif; ?>
</header>
<?php if ($flash): ?>
    <div class="mensagem <?= h($flash['tipo']) ?>"><?= h($flash['mensagem']) ?></div>
<?php endif; ?>
