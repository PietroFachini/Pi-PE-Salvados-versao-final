<?php
require_once __DIR__ . '/../conectar.php';
require_once __DIR__ . '/../includes/auth.php';

$mensagem = '';
$tipoMensagem = '';

// Valores digitados (para não perder o que o usuário já preencheu em caso de erro)
$nome = $usuario = $email = $cpfDigitado = $data = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nome        = trim($_POST['nome'] ?? '');
    $usuario     = trim($_POST['usuario'] ?? '');
    $email       = trim($_POST['email'] ?? '');
    $cpfDigitado = trim($_POST['cpf'] ?? '');
    $cpf         = preg_replace('/\D/', '', $cpfDigitado);
    $data        = $_POST['data'] ?? '';
    $senha       = $_POST['senha'] ?? '';

    // Valida a data de nascimento (formato AAAA-MM-DD, existente e não futura)
    $dataObj = DateTime::createFromFormat('!Y-m-d', $data);
    $dataValida = $dataObj
        && $dataObj->format('Y-m-d') === $data
        && $dataObj <= new DateTime('today')
        && (int) $dataObj->format('Y') >= 1900;

    if ($nome === '' || $usuario === '' || $email === '' || $cpf === '' || $data === '' || $senha === '') {
        $mensagem = 'Preencha todos os campos!';
        $tipoMensagem = 'erro';

    } elseif (mb_strlen($nome) > 100 || mb_strlen($usuario) > 50 || mb_strlen($email) > 150) {
        $mensagem = 'Algum campo excede o tamanho máximo permitido.';
        $tipoMensagem = 'erro';

    } elseif (strlen($cpf) !== 11) {
        $mensagem = 'O CPF deve conter exatamente 11 dígitos!';
        $tipoMensagem = 'erro';

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $mensagem = 'Digite um email válido!';
        $tipoMensagem = 'erro';

    } elseif (!$dataValida) {
        $mensagem = 'Informe uma data de nascimento válida!';
        $tipoMensagem = 'erro';

    } else {
        // A senha nunca é guardada em texto puro: só o hash
        $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

        try {
            $stmt = $conn->prepare(
                "INSERT INTO usuarios (nome, usuario, cpf, email, data_nascimento, senha_hash)
                 VALUES (?, ?, ?, ?, ?, ?)"
            );
            $stmt->bind_param('ssssss', $nome, $usuario, $cpf, $email, $data, $senhaHash);
            $stmt->execute();
            $stmt->close();

            $mensagem = 'Usuário cadastrado com sucesso! Agora você já pode fazer login.';
            $tipoMensagem = 'sucesso';
            $nome = $usuario = $email = $cpfDigitado = $data = ''; // limpa o formulário

        } catch (mysqli_sql_exception $e) {
            $tipoMensagem = 'erro';

            if ((int) $e->getCode() === 1062) {
                // Violação de UNIQUE: descobre qual campo já existe
                preg_match("/for key '([^']+)'/", $e->getMessage(), $m);
                $chave = isset($m[1]) ? substr(strrchr('.' . $m[1], '.'), 1) : '';

                $campos = ['usuario' => 'usuário', 'cpf' => 'CPF', 'email' => 'email'];
                $mensagem = 'Já existe um cadastro com esse ' . ($campos[$chave] ?? 'dado') . '.';
            } else {
                $mensagem = 'Erro ao cadastrar usuário. Tente novamente.';
            }
        }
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
    <title>Cadastro</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <?php include __DIR__ . '/../includes/header.php'; ?>
    <main id="login_main">
        <div id="produto_login">
            <h1>Cadastro:</h1>

            <?php if ($mensagem !== ''): ?>
                <div class="mensagem <?= h($tipoMensagem) ?>"><?= h($mensagem) ?></div>
            <?php endif; ?>

            <form action="sign_up.php" method="POST" id="form_cadastro">
                <div class="input_login">
                    <label for="nome">Nome completo:</label><br>
                    <input type="text" class="user" id="nome" name="nome" maxlength="100" placeholder="Digite seu nome completo" value="<?= h($nome) ?>">
                </div>
                <div class="input_login">
                    <label for="campo_usuario">Usuário:</label><br>
                    <input type="text" class="user" name="usuario" id="campo_usuario" maxlength="50" placeholder="EX:Fuladosilva.08" value="<?= h($usuario) ?>">
                </div>
                <div class="input_login">
                    <label for="email">Email:</label><br>
                    <input type="email" class="user" name="email" id="email" maxlength="150" placeholder="EX:fulano@gmail.com" value="<?= h($email) ?>">
                </div>
                <div class="input_login">
                    <label for="cpf">CPF:</label><br>
                    <input type="text" name="cpf" class="user" id="cpf" maxlength="14" placeholder="EX:000.000.000-42" value="<?= h($cpfDigitado) ?>">
                </div>
                <div class="input_login">
                    <label for="data">Data de nascimento:</label><br>
                    <input type="date" name="data" id="data" class="user" value="<?= h($data) ?>">
                </div>
                <div class="input_login">
                    <label for="senha">Senha:</label><br>
                    <input type="password" name="senha" id="senha" placeholder="Digite uma senha">
                </div>
                <div class="button">
                    <button type="submit" id="botao">Cadastrar</button><br>
                    <a href="../login/login.php">Tem conta?</a>
                </div>
            </form>
            <div id="alerta"></div>
        </div>
    </main>
    <footer></footer>
    <script>
        const alerta = document.getElementById("alerta");
        const formCadastro = document.getElementById("form_cadastro");

        // Campos obrigatórios e o texto exibido quando estiverem vazios
        const campos = [
            ["nome", "Nome vazio, favor preencher!"],
            ["campo_usuario", "Usuário vazio, favor preencher!"],
            ["email", "Email vazio, favor preencher!"],
            ["cpf", "CPF vazio, favor preencher!"],
            ["data", "Data de nascimento vazia, favor preencher!"],
            ["senha", "Senha vazia, favor preencher!"]
        ];

        formCadastro.addEventListener("submit", function (event) {
            alerta.innerHTML = "";
            let temErro = false;

            campos.forEach(function ([id, texto]) {
                if (document.getElementById(id).value.trim() === "") {
                    const p = document.createElement("p");
                    p.textContent = texto;
                    alerta.appendChild(p);
                    temErro = true;
                }
            });

            if (temErro) {
                event.preventDefault(); // não envia o formulário incompleto
            }
        });
    </script>
</body>
</html>
