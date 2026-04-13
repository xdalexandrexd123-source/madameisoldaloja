<?php
require_once __DIR__ . '/../includes/config.php';

$arquivo_clientes = __DIR__ . '/../data/clientes.json';

$email = trim($_POST['email'] ?? '');
$senha = $_POST['senha'] ?? '';

if ($email === '' || $senha === '') {
    $_SESSION['auth_erro'] = 'Preencha e-mail e senha.';
    header('Location: /cliente/auth.php?modo=login');
    exit;
}

$clientes = [];
if (file_exists($arquivo_clientes)) {
    $json = file_get_contents($arquivo_clientes);
    $clientes = json_decode($json, true);
    if (!is_array($clientes)) {
        $clientes = [];
    }
}

$cliente_encontrado = null;
foreach ($clientes as $cliente) {
    if (mb_strtolower(trim($cliente['email'] ?? '')) === mb_strtolower($email)) {
        $cliente_encontrado = $cliente;
        break;
    }
}

if (!$cliente_encontrado || !password_verify($senha, $cliente_encontrado['senha'] ?? '')) {
    $_SESSION['auth_erro'] = 'E-mail ou senha inválidos.';
    header('Location: /cliente/auth.php?modo=login');
    exit;
}

$_SESSION['cliente_logado'] = true;
$_SESSION['cliente_id'] = $cliente_encontrado['id'];
$_SESSION['cliente_nome'] = $cliente_encontrado['nome'];
$_SESSION['cliente_email'] = $cliente_encontrado['email'];

header('Location: /index.php');
exit;