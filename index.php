<?php
require_once __DIR__ . '/conectar.php';
require_once __DIR__ . '/includes/auth.php';

$base = '';
$busca = trim($_GET['q'] ?? '');

// Lista de produtos (com filtro opcional pela busca)
if ($busca !== '') {
    $stmt = $conn->prepare("SELECT id, nome, preco, imagem FROM produtos WHERE nome LIKE ? ORDER BY id");
    $like = '%' . $busca . '%';
    $stmt->bind_param('s', $like);
} else {
    $stmt = $conn->prepare("SELECT id, nome, preco, imagem FROM produtos ORDER BY id");
}
$stmt->execute();
$produtos = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Nomes de todos os produtos, usados nas sugestões da barra de busca
$nomes = array_column(
    $conn->query("SELECT nome FROM produtos ORDER BY nome")->fetch_all(MYSQLI_ASSOC),
    'nome'
);
$conn->close();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página inicial</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include __DIR__ . '/includes/header.php'; ?>
    <main>
        <?php if ($busca !== ''): ?>
            <h2 class="titulo">Resultados para “<?= h($busca) ?>”</h2>
        <?php endif; ?>

        <div id="fileira">
            <?php foreach ($produtos as $p): ?>
                <a href="info_page/info_page.php?id=<?= (int) $p['id'] ?>">
                    <div class="produto">
                        <img src="<?= h($p['imagem']) ?>" alt="<?= h($p['nome']) ?>">
                        <p><?= h($p['nome']) ?></p>
                        <h2><?= formatar_preco($p['preco']) ?></h2>
                    </div>
                </a>
            <?php endforeach; ?>

            <?php if (!$produtos): ?>
                <p>Nenhum produto encontrado.</p>
            <?php endif; ?>
        </div>
    </main>
    <footer>

    </footer>
    <script>
        const produtos = <?= json_encode($nomes, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?>;
        const inputBusca = document.getElementById("busca");
        const listabusca = document.getElementById("sugestoes");

        inputBusca.addEventListener("input", function () {
            const entrada = this.value.toLowerCase();
            listabusca.innerHTML = "";

            if (!entrada) return;

            const encontrado = produtos.filter(produto => produto.toLowerCase().includes(entrada));

            encontrado.forEach(produto => {
                const item = document.createElement("li");
                item.textContent = produto;

                item.addEventListener("click", function () {
                    inputBusca.value = produto;
                    listabusca.innerHTML = "";
                });

                listabusca.appendChild(item);
            });
        });

        document.addEventListener("click", function (e) {
            if (e.target !== inputBusca) {
                listabusca.innerHTML = "";
            }
        });
    </script>
</body>
</html>
