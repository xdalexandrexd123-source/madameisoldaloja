<?php
require_once __DIR__ . '/includes/config.php';

header('Content-Type: application/json; charset=utf-8');

$raw = file_get_contents('php://input');
$data = json_decode($raw, true);

if (!is_array($data)) {
    echo json_encode(['success' => false]);
    exit;
}

$cep = preg_replace('/\D+/', '', (string)($data['cep'] ?? ''));

$_SESSION['frete_escolhido'] = [
    'id' => $data['id'] ?? 0,
    'company' => $data['company'] ?? '',
    'service' => $data['service'] ?? '',
    'price' => $data['price'] ?? '0.00',
    'custom_price' => $data['custom_price'] ?? 'R$ 0,00',
    'delivery_text' => $data['delivery_text'] ?? '',
    'cep' => $cep,
];

if (strlen($cep) === 8) {
    $_SESSION['cep_frete'] = $cep;
}

echo json_encode(['success' => true]);