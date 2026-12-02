<?php
require_once __DIR__ . '/../includes/auth.php';

// Página protegida: sem login, volta para a tela de login
exigir_login('../login/login.php');

$base = '../';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrinho</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <?php include __DIR__ . '/../includes/header.php'; ?>
    <main>
        <h1>Itens do seu carrinho, <?= h($_SESSION['nome']) ?>:</h1>
        <div class="produto_carrinho">
            <img src="../img/garrafa.jpeg" alt="">
            <h1>Garrafa térmica Stanley</h1>
            <h2>R$27,50</h2>
        </div>
        <p>Quantidade: <input type="number" min="1" value="1" name="" id="quantia"></p>
        <div><p>Total:<span id="total_produto">R$27,50</span></p></div>
        <div class="produto_carrinho">
            <img src="../img/luminaria.jpg" alt="">
            <h1>luminaria</h1>
            <h2>R$300,00</h2>
        </div>
        <p>Quantidade: 1</p>
        <p>Total: R$300,00</p>
        <div class="produto_carrinho">
            <img src="../img/fone_de_ouvido_bluetooth_airbuds.png" alt="">
            <h1>Fone de ouvido bluetooth</h1>
            <h2>R$80,00</h2>
        </div>
        <p>Quantidade: 2</p>
        <p>Total: R$160,00</p>
        <hr>
        <div id="produto_info">
            <div id="preco_info">
                <h1>Calcular frete:<br></h1>
                <input type="text" placeholder="88495000" id="cep"><br>
                <br>

                <button class="botao_add_carrinho" id="botao_frete"><b>Calcular valor do frete</b></button>

                <p><br><b id="resultado_frete"></b></p>
            </div>
        </div>
        <hr>
        <div id="produto_info">
            <div id="preco_info">
                <h1>Cupom de desconto:<br></h1>
                <input type="text" placeholder="#CUPOM" id="cupom"><br>
                <br>

                <button class="botao_add_carrinho" id="botao_cupom"><b>Adicionar cupom</b></button>

                <p><br><b id="resultado_cupom"></b></p>
            </div>
        </div>
        <hr>
        <p><b>Total da compra:</b></p>
        <p><b id="total_compra">R$515,00</b></p>
        <br>
        <button class="botao_add_carrinho"><b>Finalizar compra</b></button>
    </main>
    <script>
        const quantia = document.getElementById("quantia");
        const total_produto = document.getElementById("total_produto");
        const total_compra = document.getElementById("total_compra");
        const cep = document.getElementById("cep")
        const botao_frete = document.getElementById("botao_frete");
        const resultado_frete = document.getElementById("resultado_frete");
        const cupom = document.getElementById("cupom")
        const botao_cupom = document.getElementById("botao_cupom")
        const resultado_cupom = document.getElementById("resultado_cupom");

        const preco = 27.50;
        let valor_frete = 0;
        let desconto = 0

        const fretes = {
            "88780000": 15,
            "88490000": 20,
            "88495000": 13
        }

        function atualizarTotal() {
            const quantidade = Number(quantia.value);
            const total = preco * quantidade;

            total_produto.textContent =
                `R$${total.toFixed(2).replace(".", ",")}`;

            const total_geral =
                total + 300 + 160 + valor_frete - desconto;

            total_compra.textContent =
                `R$${total_geral.toFixed(2).replace(".", ",")}`;
        }

        quantia.addEventListener("input", function() {
            atualizarTotal();
        });

        botao_frete.addEventListener("click", function() {
            const cep_digitado = cep.value;

            if (fretes[cep_digitado] != undefined) {
                valor_frete = fretes[cep_digitado];

                resultado_frete.textContent =
                    `R$${valor_frete.toFixed(2).replace(".", ",")} para ${cep_digitado}`;

                atualizarTotal();
            } else {
                valor_frete = 0;

                resultado_frete.textContent =
                    "CEP invalido, favor informar outro.";

                atualizarTotal();
            }
        });

        botao_cupom.addEventListener("click", function(){
            const cupom_digitado = cupom.value;

            if (cupom_digitado == "#CUPOMPAES") {
                desconto = 30;

                resultado_cupom.textContent = "Desconto de R$30!"
            }
            else if (cupom_digitado == "#CUPOMWALTRIK"){
                desconto = valor_frete;

                resultado_cupom.textContent = "Desconto de 100% do frete!"
            }
            else {
                desconto = 0;

                resultado_cupom.textContent = "Cupom inválido!"
            }
            atualizarTotal();
        })

        atualizarTotal();
    </script>
</body>
</html>
