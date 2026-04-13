<?php
require_once __DIR__ . '/includes/config.php';

header('Content-Type: application/json; charset=utf-8');

function ler_json_site($arquivo, $padrao = [])
{
    if (!file_exists($arquivo)) {
        return $padrao;
    }

    $dados = json_decode(file_get_contents($arquivo), true);
    return is_array($dados) ? $dados : $padrao;
}

$busca = trim($_GET['busca'] ?? '');

if (mb_strlen($busca, 'UTF-8') < 2) {
    echo json_encode([]);
    exit;
}

$produtos = ler_json_site(__DIR__ . '/data/produtos.json', []);
$busca_lower = mb_strtolower($busca, 'UTF-8');

$resultados = [];

foreach ($produtos as $produto) {
    if (($produto['status'] ?? 'ativo') !== 'ativo') {
        continue;
    }

    $texto = mb_strtolower(
        ($produto['nome'] ?? '') . ' ' .
        ($produto['descricao_curta'] ?? '') . ' ' .
        ($produto['descricao'] ?? '') . ' ' .
        ($produto['categoria'] ?? ''),
        'UTF-8'
    );

    if (mb_strpos($texto, $busca_lower) !== false) {
        $preco = $produto['preco'] ?? '0,00';
        $promo = !empty($produto['promocao_ativa']) && !empty($produto['preco_promocional']);
        $preco_final = $promo ? $produto['preco_promocional'] : $preco;

        $resultados[] = [
            'id' => (int)($produto['id'] ?? 0),
            'nome' => $produto['nome'] ?? '',
            'categoria' => $produto['categoria'] ?? '',
            'imagem' => $produto['imagem'] ?? '/assets/img/placeholder.jpg',
            'preco' => $preco_final
        ];
    }

    if (count($resultados) >= 6) {
        break;
    }
}

echo json_encode($resultados, JSON_UNESCAPED_UNICODE);