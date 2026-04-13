<?php

function me_config(): array
{
    static $config = null;

    if ($config === null) {
        $config = require __DIR__ . '/melhor_envio_config.php';
    }

    return $config;
}

function me_oauth_config(): array
{
    $config = me_config();
    $arquivo = $config['oauth_config_file'] ?? '';

    if ($arquivo === '' || !file_exists($arquivo)) {
        return [];
    }

    $dados = require $arquivo;
    return is_array($dados) ? $dados : [];
}

function me_token_file(): string
{
    $config = me_config();
    return (string)($config['token_file'] ?? (__DIR__ . '/../data/melhor_envio_tokens.json'));
}

function me_ler_tokens(): array
{
    $arquivo = me_token_file();

    if (!file_exists($arquivo)) {
        return [];
    }

    $dados = json_decode(file_get_contents($arquivo), true);
    return is_array($dados) ? $dados : [];
}

function me_salvar_tokens(array $tokens): bool
{
    $arquivo = me_token_file();
    $json = json_encode($tokens, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    return file_put_contents($arquivo, $json) !== false;
}

function me_limpar_cep(string $cep): string
{
    return preg_replace('/\D+/', '', $cep);
}

function me_preco_para_float($valor): float
{
    $valor = (string)$valor;
    $valor = str_replace('.', '', $valor);
    $valor = str_replace(',', '.', $valor);
    return (float)$valor;
}

function me_numero($valor, int $decimals = 2): string
{
    return number_format((float)$valor, $decimals, '.', '');
}

function me_curl_json_post(string $url, array $payload, array $headers = []): array
{
    $ch = curl_init($url);

    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POSTFIELDS => json_encode($payload, JSON_UNESCAPED_UNICODE),
        CURLOPT_HTTPHEADER => array_merge([
            'Accept: application/json',
            'Content-Type: application/json',
        ], $headers),
        CURLOPT_TIMEOUT => 30,
    ]);

    $raw = curl_exec($ch);
    $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_error($ch);

    curl_close($ch);

    $decoded = json_decode((string)$raw, true);

    return [
        'ok' => $curlError === '' && $httpCode >= 200 && $httpCode < 300,
        'http_code' => $httpCode,
        'curl_error' => $curlError,
        'raw' => $raw,
        'data' => is_array($decoded) ? $decoded : null,
    ];
}

function me_curl_form_post(string $url, array $payload, array $headers = []): array
{
    $ch = curl_init($url);

    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POSTFIELDS => http_build_query($payload),
        CURLOPT_HTTPHEADER => array_merge([
            'Accept: application/json',
            'Content-Type: application/x-www-form-urlencoded',
        ], $headers),
        CURLOPT_TIMEOUT => 30,
    ]);

    $raw = curl_exec($ch);
    $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_error($ch);

    curl_close($ch);

    $decoded = json_decode((string)$raw, true);

    return [
        'ok' => $curlError === '' && $httpCode >= 200 && $httpCode < 300,
        'http_code' => $httpCode,
        'curl_error' => $curlError,
        'raw' => $raw,
        'data' => is_array($decoded) ? $decoded : null,
    ];
}

function me_get_access_token(): array
{
    $tokens = me_ler_tokens();

    if (!empty($tokens['access_token'])) {
        return [
            'success' => true,
            'access_token' => (string)$tokens['access_token'],
            'tokens' => $tokens,
        ];
    }

    return [
        'success' => false,
        'message' => 'Access token não encontrado. Conecte o Melhor Envio primeiro.',
        'debug' => [
            'token_file' => me_token_file(),
            'tokens' => $tokens,
        ],
    ];
}

function me_refresh_access_token(): array
{
    $oauth = me_oauth_config();
    $config = me_config();
    $tokens = me_ler_tokens();

    $refreshToken = trim((string)($tokens['refresh_token'] ?? ''));
    $clientId = trim((string)($oauth['client_id'] ?? ''));
    $clientSecret = trim((string)($oauth['client_secret'] ?? ''));
    $redirectUri = trim((string)($oauth['redirect_uri'] ?? ''));
    $baseUrl = rtrim((string)($config['base_url'] ?? ''), '/');

    if ($refreshToken === '' || $clientId === '' || $clientSecret === '' || $redirectUri === '' || $baseUrl === '') {
        return [
            'success' => false,
            'message' => 'Configuração de refresh do Melhor Envio incompleta.',
            'debug' => [
                'refresh_token' => $refreshToken !== '' ? 'ok' : 'faltando',
                'client_id' => $clientId !== '' ? 'ok' : 'faltando',
                'client_secret' => $clientSecret !== '' ? 'ok' : 'faltando',
                'redirect_uri' => $redirectUri !== '' ? 'ok' : 'faltando',
                'base_url' => $baseUrl !== '' ? $baseUrl : 'faltando',
            ],
        ];
    }

    $url = $baseUrl . '/oauth/token';

    $response = me_curl_form_post($url, [
        'grant_type' => 'refresh_token',
        'client_id' => $clientId,
        'client_secret' => $clientSecret,
        'redirect_uri' => $redirectUri,
        'refresh_token' => $refreshToken,
    ]);

    if (!$response['ok'] || !is_array($response['data'])) {
        return [
            'success' => false,
            'message' => 'Falha ao renovar token.',
            'debug' => [
                'http_code' => $response['http_code'],
                'curl_error' => $response['curl_error'],
                'response' => $response['data'] ?? $response['raw'],
            ],
        ];
    }

    $novo = [
        'access_token' => $response['data']['access_token'] ?? '',
        'refresh_token' => $response['data']['refresh_token'] ?? $refreshToken,
        'token_type' => $response['data']['token_type'] ?? 'Bearer',
        'expires_in' => $response['data']['expires_in'] ?? null,
        'created_at' => date('c'),
    ];

    me_salvar_tokens($novo);

    return [
        'success' => true,
        'access_token' => (string)$novo['access_token'],
        'tokens' => $novo,
    ];
}

function me_calcular_pacote_do_carrinho(array $carrinho): array
{
    $config = me_config();
    $padrao = $config['default_package'];

    $pesoTotal = 0.0;
    $quantidadeTotal = 0;

    foreach ($carrinho as $item) {
        $qtd = max(1, (int)($item['quantidade'] ?? 1));
        $quantidadeTotal += $qtd;

        $pesoItem = isset($item['peso']) ? (float)$item['peso'] : (float)$padrao['weight'];
        $pesoTotal += $pesoItem * $qtd;
    }

    if ($pesoTotal <= 0) {
        $pesoTotal = (float)$padrao['weight'];
    }

    $width  = (float)$padrao['width'];
    $height = (float)$padrao['height'] + max(0, $quantidadeTotal - 1) * 1.5;
    $length = (float)$padrao['length'];

    return [
        'weight' => $pesoTotal,
        'width' => $width,
        'height' => $height,
        'length' => $length,
        'quantity_total' => $quantidadeTotal,
    ];
}

function me_montar_produtos_payload(array $carrinho): array
{
    $produtos = [];

    foreach ($carrinho as $item) {
        $qtd = max(1, (int)($item['quantidade'] ?? 1));
        $valorUnit = me_preco_para_float($item['preco'] ?? '0,00');

        $nome = trim((string)($item['nome'] ?? 'Produto'));
        if (!empty($item['cor'])) {
            $nome .= ' - Cor ' . trim((string)$item['cor']);
        }
        if (!empty($item['tamanho'])) {
            $nome .= ' - Tam ' . trim((string)$item['tamanho']);
        }

        $produtos[] = [
            'id' => (string)($item['id'] ?? uniqid('p_', true)),
            'width' => 1,
            'height' => 1,
            'length' => 1,
            'weight' => 0.1,
            'insurance_value' => me_numero($valorUnit),
            'quantity' => $qtd,
            'description' => $nome,
        ];
    }

    return $produtos;
}

function me_request_calculate(array $carrinho, string $cepDestino, string $accessToken): array
{
    $config = me_config();
    $pacote = me_calcular_pacote_do_carrinho($carrinho);

    $valorSeguro = array_reduce($carrinho, function ($carry, $item) {
        $preco = me_preco_para_float($item['preco'] ?? '0,00');
        $qtd = max(1, (int)($item['quantidade'] ?? 1));
        return $carry + ($preco * $qtd);
    }, 0.0);

    $payload = [
        'from' => [
            'postal_code' => me_limpar_cep((string)$config['from']['postal_code']),
            'address' => (string)$config['from']['address'],
            'number' => (string)$config['from']['number'],
            'district' => (string)$config['from']['district'],
            'city' => (string)$config['from']['city'],
            'state_abbr' => (string)$config['from']['state_abbr'],
            'country_id' => (string)$config['from']['country_id'],
        ],
        'to' => [
            'postal_code' => $cepDestino,
        ],
        'products' => me_montar_produtos_payload($carrinho),
        'volumes' => [[
            'weight' => me_numero($pacote['weight'], 3),
            'width' => (int) ceil($pacote['width']),
            'height' => (int) ceil($pacote['height']),
            'length' => (int) ceil($pacote['length']),
        ]],
        'options' => [
            'receipt' => false,
            'own_hand' => false,
            'insurance_value' => me_numero($valorSeguro),
        ],
    ];

    $url = rtrim((string)$config['base_url'], '/') . '/api/v2/me/shipment/calculate';

    $response = me_curl_json_post($url, $payload, [
        'Authorization: Bearer ' . $accessToken,
        'User-Agent: ' . $config['user_agent'],
    ]);

    $response['request_debug'] = [
        'url' => $url,
        'payload' => $payload,
        'package' => $pacote,
        'from_postal_code' => $payload['from']['postal_code'],
        'to_postal_code' => $payload['to']['postal_code'],
    ];

    return $response;
}

function me_normalizar_opcoes($data): array
{
    $opcoes = [];

    foreach ((array)$data as $linha) {
        if (!is_array($linha)) {
            continue;
        }

        $preco = $linha['price'] ?? null;
        $company = $linha['company']['name'] ?? ($linha['company']['slug'] ?? 'Transportadora');
        $service = $linha['name'] ?? 'Frete';
        $deliveryRange = $linha['delivery_range'] ?? [];

        $minDays = $deliveryRange['min'] ?? null;
        $maxDays = $deliveryRange['max'] ?? null;

        if ($preco === null || $preco === '' || $preco === 'null') {
            continue;
        }

        $opcoes[] = [
            'id' => (int)($linha['id'] ?? 0),
            'company' => (string)$company,
            'service' => (string)$service,
            'price' => (string)$preco,
            'custom_price' => 'R$ ' . number_format((float)$preco, 2, ',', '.'),
            'delivery_text' => ($minDays !== null && $maxDays !== null)
                ? (($minDays === $maxDays) ? "{$minDays} dia(s) útil(is)" : "{$minDays} a {$maxDays} dias úteis")
                : 'Prazo indisponível',
        ];
    }

    usort($opcoes, function ($a, $b) {
        return (float)$a['price'] <=> (float)$b['price'];
    });

    return $opcoes;
}

function me_calcular_frete(array $carrinho, string $cepDestino): array
{
    $config = me_config();

    if (empty($config['enabled'])) {
        return [
            'success' => false,
            'message' => 'Melhor Envio desativado.',
            'options' => [],
        ];
    }

    $cepDestino = me_limpar_cep($cepDestino);
    if (strlen($cepDestino) !== 8) {
        return [
            'success' => false,
            'message' => 'CEP inválido.',
            'options' => [],
        ];
    }

    $tokenResult = me_get_access_token();
    if (!$tokenResult['success']) {
        return [
            'success' => false,
            'message' => $tokenResult['message'] ?? 'Token não encontrado.',
            'debug' => $tokenResult['debug'] ?? null,
            'options' => [],
        ];
    }

    $response = me_request_calculate($carrinho, $cepDestino, $tokenResult['access_token']);

    if ((int)$response['http_code'] === 401) {
        $refresh = me_refresh_access_token();

        if (!$refresh['success']) {
            return [
                'success' => false,
                'message' => 'Token expirado e não foi possível renovar.',
                'debug' => $refresh['debug'] ?? null,
                'options' => [],
            ];
        }

        $response = me_request_calculate($carrinho, $cepDestino, $refresh['access_token']);
    }

    if (!$response['ok']) {
        return [
            'success' => false,
            'message' => 'Falha ao calcular frete.',
            'debug' => [
                'http_code' => $response['http_code'],
                'curl_error' => $response['curl_error'],
                'response' => $response['data'] ?? $response['raw'],
                'request' => $response['request_debug'] ?? null,
            ],
            'options' => [],
        ];
    }

    $opcoes = me_normalizar_opcoes($response['data']);

    if (empty($opcoes)) {
        return [
            'success' => false,
            'message' => 'A API respondeu, mas nenhuma opção de frete válida foi retornada.',
            'debug' => [
                'response' => $response['data'],
                'request' => $response['request_debug'] ?? null,
            ],
            'options' => [],
        ];
    }

    return [
        'success' => true,
        'message' => '',
        'options' => $opcoes,
    ];
}