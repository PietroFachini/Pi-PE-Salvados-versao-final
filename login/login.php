<?php
require_once __DIR__ . '/../conectar.php';
require_once __DIR__ . '/../includes/auth.php';

if (esta_logado()) {
    header('Location: ../index.php');
    exit;
}

$mensagem = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $usuario = trim($_POST['usuario'] ?? '');
    $senha   = $_POST['senha'] ?? '';

    if ($usuario === '' || $senha === '') {
        $mensagem = 'Preencha todos os campos.';
    } else {
        $stmt = $conn->prepare("SELECT id, nome, usuario, senha_hash FROM usuarios WHERE usuario = ?");
        $stmt->bind_param('s', $usuario);
        $stmt->execute();
        $dados = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($dados && password_verify($senha, $dados['senha_hash'])) {
            // Login OK: cria a sessão (e troca o ID dela por segurança)
            session_regenerate_id(true);
            $_SESSION['usuario_id'] = (int) $dados['id'];
            $_SESSION['usuario']    = $dados['usuario'];
            $_SESSION['nome']       = $dados['nome'];

            flash_set('sucesso', 'Login realizado com sucesso!');
            header('Location: ../index.php');
            exit;
        }

        $mensagem = 'Usuário ou senha incorretos.';
    }
}

$conn->close();
$base = '../';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <?php include __DIR__ . '/../includes/header.php'; ?>
    <main id="login_main">
        <div id="produto_login">
            <h1>Login</h1>

            <?php if ($mensagem !== ''): ?>
                <div class="mensagem erro"><?= h($mensagem) ?></div>
            <?php endif; ?>

            <form action="login.php" method="post" id="login">
                <div class="input_login">
                    <label for="user">Usuário:</label><br>
                    <input type="text" id="user" name="usuario" class="user" value="<?= h($_POST['usuario'] ?? '') ?>">
                </div>
                <div class="input_login">
                    <label for="password">Senha:</label><br>
                    <input type="password" name="senha" id="password">
                </div>
                <div class="button">
                    <button type="submit" id="botao">Entrar</button><br>
                    <a href="../sign_up/sign_up.php">Não tem conta?</a>
                </div>
            </form>
            <div id="alerta"></div>
        </div>
    </main>
    <footer></footer>
    <script>
        const alerta = document.getElementById("alerta");
        const login = document.getElementById("user");
        const senha = document.getElementById("password");
        const formulario = document.getElementById("login");

        formulario.addEventListener("submit", function (event) {

            alerta.textContent = "";

            if (login.value.trim() == "" && senha.value == "") {
                event.preventDefault();
                alerta.textContent = "Usuário e senha vazios, favor preencher corretamente!";
            }
            else if (login.value.trim() == "") {
                event.preventDefault();
                alerta.textContent = "Usuário vazio, favor preencher corretamente!";
            }
            else if (senha.value == "") {
                event.preventDefault();
                alerta.textContent = "Senha vazia, favor preencher corretamente!";
            }
        });
    </script>
</body>
</html>
