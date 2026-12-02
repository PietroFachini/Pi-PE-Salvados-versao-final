<?php
require_once __DIR__ . '/../conectar.php';
require_once __DIR__ . '/../includes/auth.php';

$id = (int) ($_GET['id'] ?? 0);

$stmt = $conn->prepare("SELECT id, nome, preco, imagem, descricao FROM produtos WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$produto = $stmt->get_result()->fetch_assoc();
$stmt->close();
$conn->close();

// Produto inexistente
if (!$produto) {
    header('Location: ../index.php');
    exit;
}

$base = '../';
$preco = (float) $produto['preco'];
$paragrafos = array_filter(array_map('trim', preg_split('/\R{2,}/', (string) $produto['descricao'])));
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= h($produto['nome']) ?></title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <?php include __DIR__ . '/../includes/header.php'; ?>
    <main>
        <div class="titulo">
            <h1><?= h($produto['nome']) ?></h1>
        </div>
        <div id="fileira_info">
            <img src="../<?= h($produto['imagem']) ?>" alt="<?= h($produto['nome']) ?>" id="img_info">
        </div>
        <div class="produto_info">
            <div>
                <h1 id="valor_final"><?= formatar_preco($preco) ?> <br></h1>
                <p>ou até 5 x <?= number_format($preco / 5, 2, ',', '.') ?> <br></p>
                <p>Selecione a quantidade:</p>
                <input type="number" min="1" value="1" id="quantia"><br>
                <br>
                <button class="botao_add_carrinho"><b>Adicionar ao Carrinho</b></button>
            </div>
        </div>
        <div class="produto_info">
            <div>
                <h1>Calcular prazo:<br></h1>
                <input type="number" placeholder="88495000"><br>
                <br>
                <button class="botao_add_carrinho"><b>Calcular prazo de entrega</b></button>
                <p><br><b>Entre 34 de Abril e 1 de Janeiro para 88495-000</b></p>
            </div>
        </div>
        <hr>
        <div class="titulo">
            <h1>Descrição:</h1>
        </div>
        <?php foreach ($paragrafos as $texto): ?>
            <h3><?= h($texto) ?></h3>
            <br>
        <?php endforeach; ?>

        <?php if ((int) $produto['id'] === 1): // Destaques e avaliações de exemplo (só da garrafa Stanley) ?>
        <h2>Destaques:</h2>
        <br>
        <ul>
            <li><h3>Material resistente em aço inoxidável;</h3></li>
            <li><h3>Conserva a temperatura por horas;</h3></li>
            <li><h3>Tampa com vedação eficiente;</h3></li>
            <li><h3>Alça para transporte;</h3></li>
            <li><h3>Design moderno e elegante.</h3></li>
        </ul>
        <br>
        <?php endif; ?>

        <hr>
        <div class="titulo">
            <h1>Formas de pagamento:</h1>
        </div>
        <div id="fileira">
            <a href="#">
                <div class="produto">
                    <div class="titulo">
                        <h2>Pix</h2>
                    </div>
                    <img src="../img/PIX.jpg" alt="">
                </div>
            </a>

            <a href="#">
                <div class="titulo">
                        <h3>Boleto</h3>
                    </div>
                <div class="produto">
                    <img src="../img/boleto.png" alt="">
                </div>
            </a>

            <a href="#">
                <div class="titulo">
                    <h3>Débito</h3>
                </div>
                <div class="produto">
                    <img src="../img/debito.png" alt="">
                </div>
            </a>

            <div>
                <div class="titulo">
                        <h3>Crédito</h3>
                    </div>
                <div class="produto">
                    <img src="../img/credito.jpg" alt=""><br>
                    <label>Escolha quantas parcelas:</label><br>
                    <select>
                        <?php for ($n = 1; $n <= 5; $n++): ?>
                            <option><?= $n ?>x<?= number_format($preco / $n, 2, ',', '.') ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
            </div>
        </div>

        <?php if ((int) $produto['id'] === 1): ?>
        <hr>
        <div id="titulo">
            <h1>Avaliações:</h1>
        </div>
        <br>
        <br>
        <div class="produto_info">
            <img src="../img/comentario.png" alt="">
            <h1>Pedro Henrique Viera</h1>
            <div  class="texto_comentario">
                <p>⭐⭐⭐⭐⭐</p>
                <p><u>03/04/26</u></p>
                <br>
                <p>
                    a garrafa é extremamente robusta. Dá pra sentir que o material é de alta qualidade, com aço inoxidável bem resistente. Já deixei cair algumas vezes (sem querer 😅) e não aconteceu absolutamente nada — nem amassado, nem perda de eficiência. Nesse ponto, ela realmente entrega o que a marca promete: durabilidade acima da média.
                </p>
                <p>
                    Em relação ao isolamento térmico, é onde ela mais se destaca. Mantém bebidas quentes por muitas horas — no meu caso, café ficou quente por praticamente o dia inteiro.
                </p>
            </div>
        </div>
        <br>
        <div class="produto_info">
            <img src="../img/comentario.png" alt="">
            <h1>Pietro Fachini Soares</h1>
            <div  class="texto_comentario">
                <p><u>12/04/26</u></p>
                <br>
                <p>⭐⭐⭐⭐</p>
                <p>
                    A bicha é boa mesmo👍. Só não dou 5 por que a vida não é um morango.
                </p>
            </div>
        </div>
        <br>
        <div class="produto_info">
            <img src="../img/comentario.png" alt="">
            <h1>Arthur Dylan</h1>
            <div  class="texto_comentario">
                <p>⭐⭐⭐</p>
                <p><u>12/03/26</u></p>
                <br>
                <p>
                    Não posso avaliar pois levo aos meus treinos de basquete e todos bebem nela menos eu. <br> Não sei nem a temperatura da água🥺.
                </p>
            </div>
        </div>
        <br>
        <div class="produto_info">
            <img src="../img/comentario.png" alt="">
            <h1>Manoel Gomes</h1>
            <div  class="texto_comentario">
                <p>⭐</p>
                <p><u>01/03/26</u></p>
                <br>
                <p>
                    Não chegou. QUERO MEU DINHEIRO DE VOLTA!!!
                </p>
            </div>
        </div>
        <?php endif; ?>
    </main>
    <script>
        const valor_final = document.getElementById("valor_final");
        const quantia = document.getElementById("quantia");

        const preco = <?= json_encode($preco) ?>;

        quantia.addEventListener("input", function () {
            const quantidade = Number(quantia.value);
            const valor = preco * quantidade;

            valor_final.textContent = `R$${valor.toFixed(2).replace(".", ",")}`;
        });
    </script>
</body>
</html>
