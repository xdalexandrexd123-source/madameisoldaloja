<?php
require_once __DIR__ . '/includes/config.php';

function ler_json_site($arquivo, $padrao = [])
{
    if (!file_exists($arquivo)) {
        return $padrao;
    }

    $dados = json_decode(file_get_contents($arquivo), true);
    return is_array($dados) ? $dados : $padrao;
}

$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
$quantidade = isset($_POST['quantidade']) ? (int) $_POST['quantidade'] : 1;
$cor = trim($_POST['cor'] ?? '');
$tamanho = trim($_POST['tamanho'] ?? '');

if ($id <= 0) {
    $_SESSION['carrinho_erro'] = 'Produto inválido.';
    header('Location: /catalogo.php');
    exit;
}

if ($quantidade < 1) {
    $quantidade = 1;
}

$produtos = ler_json_site(__DIR__ . '/data/produtos.json', []);
$produto = null;

foreach ($produtos as $item) {
    if ((int)($item['id'] ?? 0) === $id && ($item['status'] ?? 'ativo') === 'ativo') {
        $produto = $item;
        break;
    }
}

if (!$produto) {
    $_SESSION['carrinho_erro'] = 'Produto não encontrado ou indisponível.';
    header('Location: /catalogo.php');
    exit;
}

$tem_cores = !empty($produto['cores']) && is_array($produto['cores']);
$tem_tamanhos = !empty($produto['tamanhos']) && is_array($produto['tamanhos']);

if ($tem_cores && $cor === '') {
    $_SESSION['carrinho_erro'] = 'Selecione uma cor antes de adicionar ao carrinho.';
    header('Location: /produto.php?id=' . $id);
    exit;
}

if ($tem_tamanhos && $tamanho === '') {
    $_SESSION['carrinho_erro'] = 'Selecione um tamanho antes de adicionar ao carrinho.';
    header('Location: /produto.php?id=' . $id);
    exit;
}

$cor_valida = true;
if ($tem_cores) {
    $cor_valida = false;
    foreach ($produto['cores'] as $item_cor) {
        if (($item_cor['nome'] ?? '') === $cor) {
            $cor_valida = true;
            break;
        }
    }
}

$tamanho_valido = true;
if ($tem_tamanhos) {
    $tamanho_valido = in_array($tamanho, $produto['tamanhos'], true);
}

if (!$cor_valida || !$tamanho_valido) {
    $_SESSION['carrinho_erro'] = 'As opções escolhidas são inválidas.';
    header('Location: /produto.php?id=' . $id);
    exit;
}

$preco_base = $produto['preco'] ?? '0,00';
$promocao_ativa = !empty($produto['promocao_ativa']) && !empty($produto['preco_promocional']);
$preco_final = $promocao_ativa ? $produto['preco_promocional'] : $preco_base;

$item_carrinho = [
    'id' => (int)$produto['id'],
    'nome' => $produto['nome'] ?? '',
    'imagem' => $produto['imagem'] ?? '/assets/img/placeholder.jpg',
    'categoria' => $produto['categoria'] ?? '',
    'preco' => $preco_final,
    'preco_original' => $preco_base,
    'promocao_ativa' => $promocao_ativa,
    'quantidade' => $quantidade,
    'cor' => $cor,
    'tamanho' => $tamanho
];

if (!isset($_SESSION['carrinho']) || !is_array($_SESSION['carrinho'])) {
    $_SESSION['carrinho'] = [];
}

$encontrou = false;

foreach ($_SESSION['carrinho'] as $index => $item) {
    $mesmo_id = (int)($item['id'] ?? 0) === (int)$item_carrinho['id'];
    $mesma_cor = (string)($item['cor'] ?? '') === (string)$item_carrinho['cor'];
    $mesmo_tamanho = (string)($item['tamanho'] ?? '') === (string)$item_carrinho['tamanho'];

    if ($mesmo_id && $mesma_cor && $mesmo_tamanho) {
        $_SESSION['carrinho'][$index]['quantidade'] = (int)($_SESSION['carrinho'][$index]['quantidade'] ?? 0) + $quantidade;
        $_SESSION['carrinho'][$index]['preco'] = $item_carrinho['preco'];
        $_SESSION['carrinho'][$index]['preco_original'] = $item_carrinho['preco_original'];
        $_SESSION['carrinho'][$index]['promocao_ativa'] = $item_carrinho['promocao_ativa'];
        $encontrou = true;
        break;
    }
}

if (!$encontrou) {
    $_SESSION['carrinho'][] = $item_carrinho;
}

$_SESSION['carrinho_sucesso'] = 'Produto adicionado ao carrinho com sucesso.';
header('Location: /produto.php?id=' . $id);
exit;