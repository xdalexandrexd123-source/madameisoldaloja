<?php
require_once __DIR__ . '/includes/config.php';

$cfg = require __DIR__ . '/includes/melhor_envio_oauth_config.php';

$baseUrl = rtrim($cfg['base_url'], '/');

$params = [
    'client_id' => $cfg['client_id'],
    'redirect_uri' => $cfg['redirect_uri'],
    'response_type' => 'code',
    'scope' => $cfg['scope'],
];

$url = $baseUrl . '/oauth/authorize?' . http_build_query($params);

header('Location: ' . $url);
exit;