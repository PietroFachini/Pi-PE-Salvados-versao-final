# PI-PE-Salvados

Loja virtual simples em PHP + MariaDB (XAMPP).

## Como rodar

1. Copie a pasta do projeto para `C:\xampp\htdocs\` (ex.: `C:\xampp\htdocs\PI-PE-Salvados-main`).
2. No painel do XAMPP, inicie **Apache** e **MySQL (MariaDB)**.
3. Abra o phpMyAdmin (`http://localhost/phpmyadmin`) > aba **Importar** > escolha `banco/cadastro_usuarios.sql` > **Executar**.
   O script cria o banco `cadastro_usuarios` com as tabelas `usuarios` e `produtos` (6 produtos já cadastrados).
4. Acesse `http://localhost/PI-PE-Salvados-main/`.

Se o seu MariaDB tiver senha para o `root`, ajuste em `conectar.php`.

## Páginas

| Página | Arquivo |
| --- | --- |
| Inicial (produtos vindos do banco) | `index.php` |
| Detalhe do produto | `info_page/info_page.php?id=N` |
| Cadastro de usuário | `sign_up/sign_up.php` |
| Login / Logout | `login/login.php`, `login/logout.php` |
| Carrinho (**protegida**, exige login) | `cart/cart.php` |

Arquivos compartilhados: `conectar.php` (conexão), `includes/auth.php` (sessão e funções), `includes/header.php` (cabeçalho).
