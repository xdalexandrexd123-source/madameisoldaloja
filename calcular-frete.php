<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/melhor_envio.php';

header('Content-Type: application/json; charset=utf-8');

function buscar_cep_viacep(string $cep): array
{
    $url = 'https://viacep.com.br/ws/' . $cep . '/json/';

    $context = stream_context_create([
        'http' => [
            'method' => 'GET',
            'timeout' => 10,
            'header' => "Accept: application/json\r\n"
        ]
    ]);

    $response = @file_get_contents($url, false, $context);

    if ($response === false) {
        return [];
    }

    $data = json_decode($response, true);
    return is_array($data) ? $data : [];
}

try {
    if (!function_exists('me_limpar_cep')) {
        throw new Exception('Função me_limpar_cep não encontrada no melhor_envio.php');
    }

    if (!function_exists('me_calcular_frete')) {
        throw new Exception('Função me_calcular_frete não encontrada no melhor_envio.php');
    }

    $carrinho = $_SESSION['carrinho'] ?? [];
    if (!is_array($carrinho) || empty($carrinho)) {
        echo json_encode([
            'success' => false,
            'message' => 'Carrinho vazio.'
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $cep = trim($_POST['cep'] ?? $_GET['cep'] ?? '');
    $cepLimpo = me_limpar_cep($cep);

    if (strlen($cepLimpo) !== 8) {
        echo json_encode([
            'success' => false,
            'message' => 'Informe um CEP válido com 8 números.'
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    // CONSULTA O CEP PARA VER SE É LUCAS DO RIO VERDE
    $dadosCep = buscar_cep_viacep($cepLimpo);

    $cidade = mb_strtolower(trim((string)($dadosCep['localidade'] ?? '')), 'UTF-8');
    $uf = strtoupper(trim((string)($dadosCep['uf'] ?? '')));

    if ($cidade === 'lucas do rio verde' && $uf === 'MT') {
        echo json_encode([
            'success' => true,
            'options' => [[
                'id' => 0,
                'company' => 'Entrega local',
                'service' => 'Frete grátis',
                'price' => '0.00',
                'custom_price' => 'Grátis',
                'delivery_text' => 'Entrega local'
            ]]
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    // SE NÃO FOR LUCAS DO RIO VERDE, CALCULA PELO MELHOR ENVIO
    $resultado = me_calcular_frete($carrinho, $cepLimpo);

    if (!is_array($resultado)) {
        throw new Exception('me_calcular_frete não retornou um array válido.');
    }

    echo json_encode($resultado, JSON_UNESCAPED_UNICODE);
    exit;

} catch (Throwable $e) {
    echo json_encode([
        'success' => false,
        'message' => 'ERRO PHP: ' . $e->getMessage(),
        'file' => $e->getFile(),
        'line' => $e->getLine()
    ], JSON_UNESCAPED_UNICODE);
    exit;
}