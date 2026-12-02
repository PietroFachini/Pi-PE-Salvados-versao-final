<?php
// Funções compartilhadas: sessão, autenticação, mensagens e formatação.

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}


function h($texto): string
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}


function formatar_preco($valor): string
{
    return 'R$' . number_format((float) $valor, 2, ',', '.');
}

function esta_logado(): bool
{
    return isset($_SESSION['usuario_id']);
}


 // Protege uma página: se não estiver logado, volta para o login.
function exigir_login(string $caminho_login): void
{
    if (!esta_logado()) {
        flash_set('erro', 'Você precisa fazer login para acessar esta página.');
        header('Location: ' . $caminho_login);
        exit;
    }
}


function flash_set(string $tipo, string $mensagem): void
{
    $_SESSION['flash'] = ['tipo' => $tipo, 'mensagem' => $mensagem];
}


function flash_get(): ?array
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}
