<?php
require_once __DIR__ . '/includes/config.php';

$cfg = require __DIR__ . '/includes/melhor_envio_oauth_config.php';

function me_post_form(string $url, array $data): array
{
    $ch = curl_init($url);

    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POSTFIELDS => http_build_query($data),
        CURLOPT_HTTPHEADER => [
            'Accept: application/json',
            'Content-Type: application/x-www-form-urlencoded',
        ],
        CURLOPT_TIMEOUT => 30,
    ]);

    $raw = curl_exec($ch);
    $http = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $err = curl_error($ch);
    curl_close($ch);

    return [
        'http' => $http,
        'error' => $err,
        'raw' => $raw,
        'json' => json_decode((string) $raw, true),
    ];
}

$code = trim($_GET['code'] ?? '');

if ($code === '') {
    http_response_code(400);
    echo 'Código de autorização não recebido.';
    exit;
}

$tokenUrl = rtrim($cfg['base_url'], '/') . '/oauth/token';

$response = me_post_form($tokenUrl, [
    'grant_type' => 'authorization_code',
    'client_id' => $cfg['client_id'],
    'client_secret' => $cfg['client_secret'],
    'redirect_uri' => $cfg['redirect_uri'],
    'code' => $code,
]);

if ($response['error'] !== '' || $response['http'] < 200 || $response['http'] >= 300 || !is_array($response['json'])) {
    http_response_code(500);
    echo '<pre>Erro ao obter token.' . "\n\n";
    echo 'HTTP: ' . $response['http'] . "\n";
    echo 'cURL: ' . $response['error'] . "\n";
    echo 'Resposta: ' . htmlspecialchars((string)$response['raw']) . '</pre>';
    exit;
}

$tokenData = [
    'access_token' => $response['json']['access_token'] ?? '',
    'refresh_token' => $response['json']['refresh_token'] ?? '',
    'token_type' => $response['json']['token_type'] ?? 'Bearer',
    'expires_in' => $response['json']['expires_in'] ?? null,
    'created_at' => date('c'),
];

file_put_contents(
    $cfg['token_file'],
    json_encode($tokenData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
);

echo '<h1>Melhor Envio conectado com sucesso.</h1>';
echo '<p>Os tokens foram salvos no servidor.</p>';
echo '<p><a href="/carrinho.php">Voltar para o carrinho</a></p>';