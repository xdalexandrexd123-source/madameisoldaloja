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

// remove o banner
$banners = array_filter($banners, function ($b) use ($id) {
    return (int)$b['id'] !== $id;
});

// reorganiza array
$banners = array_values($banners);

file_put_contents($arquivo, json_encode($banners, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

header("Location: banners.php");
exit;