<?php
require_once __DIR__ . '/../includes/auth.php';

// Encerra o login: apaga os dados da sessão e troca o ID dela
$_SESSION = [];
session_regenerate_id(true);

flash_set('sucesso', 'Você saiu da sua conta.');

header('Location: login.php');
exit;
