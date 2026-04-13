<?php
require_once __DIR__ . '/includes/config.php';

$cep = preg_replace('/\D+/', '', $_POST['cep'] ?? '');

if (strlen($cep) === 8) {
    $_SESSION['cep_frete'] = $cep;
}

header('Content-Type: application/json; charset=utf-8');
echo json_encode(['success' => true]);<?php
require_once __DIR__ . '/includes/config.php';

$cep = preg_replace('/\D+/', '', $_POST['cep'] ?? '');

if (strlen($cep) === 8) {
    $_SESSION['cep_frete'] = $cep;
}

header('Content-Type: application/json; charset=utf-8');
echo json_encode(['success' => true]);