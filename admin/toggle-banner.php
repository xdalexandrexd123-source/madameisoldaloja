<?php
require_once __DIR__ . '/../includes/admin-auth.php';

$arquivo = __DIR__ . '/../data/banners.json';

if (!isset($_GET['id'])) {
    header("Location: banners.php");
    exit;
}

$id = (int) $_GET['id'];

$banners = [];

if (file_exists($arquivo)) {
    $banners = json_decode(file_get_contents($arquivo), true);
}

foreach ($banners as &$banner) {
    if ((int)$banner['id'] === $id) {
        $banner['ativo'] = !$banner['ativo']; // alterna
        break;
    }
}

file_put_contents($arquivo, json_encode($banners, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

header("Location: banners.php");
exit;