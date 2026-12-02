<?php
// Configuração de acesso ao banco (XAMPP / MariaDB)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$servername = 'localhost';
$username   = 'root';   // não aconselhável usar o root fora do ambiente local
$password   = '';
$dbname     = 'cadastro_usuarios';

/
// Assim os erros (ex.: usuário duplicado) podem ser tratados com try/catch.
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli($servername, $username, $password, $dbname);
    $conn->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    die('Conexão com o banco falhou: ' . $e->getMessage());
}
