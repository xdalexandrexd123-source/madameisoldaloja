<?php
require_once __DIR__ . '/includes/config.php';

$index = isset($_POST['index']) ? (int) $_POST['index'] : -1;

if (isset($_SESSION['carrinho']) && is_array($_SESSION['carrinho'])) {
    if ($index >= 0 && isset($_SESSION['carrinho'][$index])) {
        unset($_SESSION['carrinho'][$index]);
        $_SESSION['carrinho'] = array_values($_SESSION['carrinho']);
    }
}

header('Location: /carrinho.php');
exit;