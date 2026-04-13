<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/admin-auth.php';

$arquivo_pedidos = __DIR__ . '/../data/pedidos.json';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$status = trim($_GET['status'] ?? '');

$statusPermitidos = ['novo', 'andamento', 'enviado', 'cancelado'];

if ($id <= 0 || !in_array($status, $statusPermitidos, true)) {
    header('Location: /admin/pedidos.php');
    exit;
}

$pedidos = [];
if (file_exists($arquivo_pedidos)) {
    $json = file_get_contents($arquivo_pedidos);
    $pedidos = json_decode($json, true);
    if (!is_array($pedidos)) {
        $pedidos = [];
    }
}

foreach ($pedidos as $index => $pedido) {
    if ((int)($pedido['id'] ?? 0) === $id) {
        $pedidos[$index]['status'] = $status;
        break;
    }
}

file_put_contents($arquivo_pedidos, json_encode($pedidos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

header('Location: /admin/pedidos.php');
exit;