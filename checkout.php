<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/includes/config.php';

$page_title = 'Checkout | ' . ($site_name ?? 'Loja');

$carrinho = $_SESSION['carrinho'] ?? [];
if (!is_array($carrinho)) {
    $carrinho = [];
}

if (empty($carrinho)) {
    header('Location: /carrinho.php');
    exit;
}

function preco_para_float_checkout($valor)
{
    $valor = (string)$valor;
    $valor = str_replace('.', '', $valor);
    $valor = str_replace(',', '.', $valor);
    return (float)$valor;
}

function ler_json_checkout($arquivo, $padrao = [])
{
    if (!file_exists($arquivo)) {
        return $padrao;
    }

    $conteudo = file_get_contents($arquivo);
    $dados = json_decode($conteudo, true);

    return is_array($dados) ? $dados : $padrao;
}

function salvar_json_checkout($arquivo, $dados)
{
    $json = json_encode($dados, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

    if ($json === false) {
        throw new Exception('Falha ao gerar JSON do pedido.');
    }

    if (file_put_contents($arquivo, $json) === false) {
        throw new Exception('Não foi possível salvar o arquivo de pedidos.');
    }
}

$totalProdutos = 0.0;
foreach ($carrinho as $item) {
    $preco_item = preco_para_float_checkout($item['preco'] ?? '0,00');
    $qtd_item = (int)($item['quantidade'] ?? 0);
    $totalProdutos += ($preco_item * $qtd_item);
}

$freteEscolhido = $_SESSION['frete_escolhido'] ?? null;
$freteValor = is_array($freteEscolhido) ? (float)($freteEscolhido['price'] ?? 0) : 0.0;
$totalFinal = $totalProdutos + $freteValor;

$dados_form = [
    'nome' => '',
    'email' => '',
    'telefone' => '',
    'cpf' => '',
    'cep' => $_SESSION['cep_frete'] ?? ($_SESSION['frete_escolhido']['cep'] ?? ''),
    'endereco' => '',
    'numero' => '',
    'bairro' => '',
    'cidade' => '',
    'estado' => '',
    'complemento' => '',
    'forma_pagamento' => 'pix',
    'observacoes' => ''
];

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($dados_form as $campo => $valor) {
        $dados_form[$campo] = trim($_POST[$campo] ?? '');
    }

    try {
        if ($dados_form['nome'] === '') {
            throw new Exception('Informe seu nome completo.');
        }

        if (!filter_var($dados_form['email'], FILTER_VALIDATE_EMAIL)) {
            throw new Exception('Informe um e-mail válido.');
        }

        if ($dados_form['telefone'] === '') {
            throw new Exception('Informe seu telefone.');
        }

        if ($dados_form['cep'] === '') {
            throw new Exception('Informe o CEP.');
        }

        if ($dados_form['endereco'] === '') {
            throw new Exception('Informe o endereço.');
        }

        if ($dados_form['numero'] === '') {
            throw new Exception('Informe o número.');
        }

        if ($dados_form['bairro'] === '') {
            throw new Exception('Informe o bairro.');
        }

        if ($dados_form['cidade'] === '') {
            throw new Exception('Informe a cidade.');
        }

        if ($dados_form['estado'] === '') {
            throw new Exception('Informe o estado.');
        }

        if (!in_array($dados_form['forma_pagamento'], ['pix', 'cartao', 'boleto'], true)) {
            throw new Exception('Selecione uma forma de pagamento válida.');
        }

        if (!$freteEscolhido || !is_array($freteEscolhido)) {
            throw new Exception('Calcule e selecione um frete antes de finalizar.');
        }

        $arquivo_pedidos = __DIR__ . '/data/pedidos.json';
        $pedidos = ler_json_checkout($arquivo_pedidos, []);

        $maiorId = 0;
        foreach ($pedidos as $pedidoExistente) {
            $idExistente = (int)($pedidoExistente['id'] ?? 0);
            if ($idExistente > $maiorId) {
                $maiorId = $idExistente;
            }
        }

        $novo_id = $maiorId + 1;
        $codigo = 'PED' . str_pad((string)$novo_id, 5, '0', STR_PAD_LEFT);

        $pedido = [
            'id' => $novo_id,
            'codigo' => $codigo,
            'cliente' => $dados_form['nome'],
            'email' => $dados_form['email'],
            'telefone' => $dados_form['telefone'],
            'cpf' => $dados_form['cpf'],
            'cep' => $dados_form['cep'],
            'endereco' => $dados_form['endereco'],
            'numero' => $dados_form['numero'],
            'bairro' => $dados_form['bairro'],
            'cidade' => $dados_form['cidade'],
            'estado' => $dados_form['estado'],
            'complemento' => $dados_form['complemento'],
            'pagamento' => $dados_form['forma_pagamento'],
            'observacoes' => $dados_form['observacoes'],
            'status' => 'novo',
            'data' => date('d/m/Y H:i'),
            'itens' => array_values($carrinho),
            'frete' => [
                'empresa' => $freteEscolhido['company'] ?? '',
                'servico' => $freteEscolhido['service'] ?? '',
                'prazo' => $freteEscolhido['delivery_text'] ?? '',
                'valor' => number_format((float)($freteEscolhido['price'] ?? 0), 2, ',', '.')
            ],
            'subtotal' => number_format($totalProdutos, 2, ',', '.'),
            'total' => number_format($totalFinal, 2, ',', '.')
        ];

        $pedidos[] = $pedido;
        salvar_json_checkout($arquivo_pedidos, $pedidos);

        $_SESSION['ultimo_pedido'] = $pedido;
        unset($_SESSION['carrinho'], $_SESSION['frete_escolhido']);

        header('Location: /pedido-sucesso.php');
        exit;
    } catch (Throwable $e) {
        $erro = $e->getMessage();
    }
}

include __DIR__ . '/includes/header.php';
?>

<style>
.checkout-page-wrap { padding: 30px 0 50px; }
.checkout-topo { margin-bottom: 24px; }
.checkout-topo h1 { margin: 0 0 8px; font-size: 38px; }
.checkout-topo p { margin: 0; color: #666; }

.checkout-frete-alerta {
    background: #f8f6ef;
    border: 1px solid #e7dcc0;
    color: #5d4b1f;
    padding: 14px 16px;
    border-radius: 16px;
    margin-bottom: 18px;
}

.checkout-layout {
    display: grid;
    grid-template-columns: 1.1fr 0.9fr;
    gap: 24px;
    align-items: start;
}

.checkout-box {
    border: 1px solid #ececec;
    border-radius: 20px;
    background: #fff;
    padding: 22px;
}

.checkout-box h2 {
    margin: 0 0 18px;
    font-size: 26px;
}

.checkout-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px;
}

.checkout-grid .full { grid-column: 1 / -1; }

.checkout-resumo-lista {
    display: flex;
    flex-direction: column;
    gap: 14px;
    margin-bottom: 20px;
}

.checkout-item {
    display: grid;
    grid-template-columns: 64px 1fr auto;
    gap: 12px;
    align-items: center;
    padding-bottom: 14px;
    border-bottom: 1px solid #f1f1f1;
}

.checkout-item-img {
    width: 64px;
    height: 78px;
    border-radius: 12px;
    overflow: hidden;
    background: #f5f5f5;
    border: 1px solid #ececec;
}

.checkout-item-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.checkout-item-info strong {
    display: block;
    font-size: 15px;
    margin-bottom: 4px;
}

.checkout-item-info span {
    display: block;
    font-size: 12px;
    color: #666;
    margin-bottom: 3px;
}

.checkout-item-price {
    font-size: 16px;
    font-weight: 800;
    white-space: nowrap;
}

.checkout-total-box {
    display: flex;
    justify-content: space-between;
    gap: 14px;
    padding: 10px 0;
    border-top: 1px solid #ececec;
    color: #555;
}

.checkout-total-box.final {
    font-size: 24px;
    font-weight: 800;
    color: #111;
    border-top: none;
    padding-top: 18px;
}

.checkout-actions {
    display: flex;
    flex-direction: column;
    gap: 12px;
    margin-top: 20px;
}

@media (max-width: 980px) {
    .checkout-layout { grid-template-columns: 1fr; }
}

@media (max-width: 767px) {
    .checkout-topo h1 { font-size: 30px; }
    .checkout-grid { grid-template-columns: 1fr; }
    .checkout-item { grid-template-columns: 56px 1fr; }
    .checkout-item-price { grid-column: 2 / 3; }
}
</style>

<div class="container checkout-page-wrap">
    <div class="checkout-topo">
        <h1>Finalizar compra</h1>
        <p>Preencha seus dados para concluir o pedido.</p>
    </div>

    <?php if ($freteEscolhido): ?>
        <div class="checkout-frete-alerta">
            <strong>Frete selecionado:</strong>
            <?php echo htmlspecialchars(($freteEscolhido['company'] ?? '') . ' - ' . ($freteEscolhido['service'] ?? '')); ?>
            •
            <?php echo (float)($freteEscolhido['price'] ?? 0) === 0.0 ? 'Grátis' : 'R$ ' . number_format((float)$freteEscolhido['price'], 2, ',', '.'); ?>
            •
            <?php echo htmlspecialchars($freteEscolhido['delivery_text'] ?? ''); ?>
        </div>
    <?php endif; ?>

    <?php if ($erro !== ''): ?>
        <div class="alert-error" style="margin-bottom:18px;">
            <?php echo htmlspecialchars($erro); ?>
        </div>
    <?php endif; ?>

    <div class="checkout-layout">
        <form method="post" class="checkout-box">
            <h2>Seus dados</h2>

            <div class="checkout-grid">
                <div class="form-group full">
                    <label for="nome">Nome completo</label>
                    <input type="text" id="nome" name="nome" value="<?php echo htmlspecialchars($dados_form['nome']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="email">E-mail</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($dados_form['email']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="telefone">Telefone</label>
                    <input type="text" id="telefone" name="telefone" value="<?php echo htmlspecialchars($dados_form['telefone']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="cpf">CPF</label>
                    <input type="text" id="cpf" name="cpf" value="<?php echo htmlspecialchars($dados_form['cpf']); ?>">
                </div>

                <div class="form-group">
                    <label for="cep">CEP</label>
                    <input type="text" id="cep" name="cep" value="<?php echo htmlspecialchars($dados_form['cep']); ?>" required>
                </div>

                <div class="form-group full">
                    <label for="endereco">Endereço</label>
                    <input type="text" id="endereco" name="endereco" value="<?php echo htmlspecialchars($dados_form['endereco']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="numero">Número</label>
                    <input type="text" id="numero" name="numero" value="<?php echo htmlspecialchars($dados_form['numero']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="bairro">Bairro</label>
                    <input type="text" id="bairro" name="bairro" value="<?php echo htmlspecialchars($dados_form['bairro']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="cidade">Cidade</label>
                    <input type="text" id="cidade" name="cidade" value="<?php echo htmlspecialchars($dados_form['cidade']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="estado">Estado</label>
                    <input type="text" id="estado" name="estado" value="<?php echo htmlspecialchars($dados_form['estado']); ?>" required>
                </div>

                <div class="form-group full">
                    <label for="complemento">Complemento</label>
                    <input type="text" id="complemento" name="complemento" value="<?php echo htmlspecialchars($dados_form['complemento']); ?>">
                </div>

                <div class="form-group full">
                    <label for="forma_pagamento">Forma de pagamento</label>
                    <select id="forma_pagamento" name="forma_pagamento" required>
                        <option value="pix" <?php echo $dados_form['forma_pagamento'] === 'pix' ? 'selected' : ''; ?>>PIX</option>
                        <option value="cartao" <?php echo $dados_form['forma_pagamento'] === 'cartao' ? 'selected' : ''; ?>>Cartão</option>
                        <option value="boleto" <?php echo $dados_form['forma_pagamento'] === 'boleto' ? 'selected' : ''; ?>>Boleto</option>
                    </select>
                </div>

                <div class="form-group full">
                    <label for="observacoes">Observações</label>
                    <textarea id="observacoes" name="observacoes"><?php echo htmlspecialchars($dados_form['observacoes']); ?></textarea>
                </div>
            </div>

            <div class="checkout-actions">
                <button type="submit" class="btn btn-gold" style="width:100%;">Confirmar pedido</button>
                <a href="/carrinho.php" class="btn btn-outline-dark" style="width:100%;">Voltar ao carrinho</a>
            </div>
        </form>

        <aside class="checkout-box">
            <h2>Resumo do pedido</h2>

            <div class="checkout-resumo-lista">
                <?php foreach ($carrinho as $item): ?>
                    <?php
                    $preco_item = preco_para_float_checkout($item['preco'] ?? '0,00');
                    $qtd_item = (int)($item['quantidade'] ?? 1);
                    $subtotal = $preco_item * $qtd_item;
                    ?>
                    <div class="checkout-item">
                        <div class="checkout-item-img">
                            <img src="<?php echo htmlspecialchars($item['imagem'] ?? '/assets/img/placeholder.jpg'); ?>" alt="<?php echo htmlspecialchars($item['nome'] ?? 'Produto'); ?>">
                        </div>

                        <div class="checkout-item-info">
                            <strong><?php echo htmlspecialchars($item['nome'] ?? ''); ?></strong>

                            <?php if (!empty($item['cor'])): ?>
                                <span>Cor: <?php echo htmlspecialchars($item['cor']); ?></span>
                            <?php endif; ?>

                            <?php if (!empty($item['tamanho'])): ?>
                                <span>Tamanho: <?php echo htmlspecialchars($item['tamanho']); ?></span>
                            <?php endif; ?>

                            <span>Quantidade: <?php echo $qtd_item; ?></span>
                        </div>

                        <div class="checkout-item-price">
                            R$ <?php echo number_format($subtotal, 2, ',', '.'); ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="checkout-total-box">
                <span>Subtotal</span>
                <strong>R$ <?php echo number_format($totalProdutos, 2, ',', '.'); ?></strong>
            </div>

            <div class="checkout-total-box">
                <span>Frete</span>
                <strong>
                    <?php if ($freteEscolhido): ?>
                        <?php echo (float)$freteEscolhido['price'] === 0.0 ? 'Grátis' : 'R$ ' . number_format($freteValor, 2, ',', '.'); ?>
                    <?php else: ?>
                        Não calculado
                    <?php endif; ?>
                </strong>
            </div>

            <?php if ($freteEscolhido): ?>
                <div class="checkout-total-box">
                    <span>Entrega</span>
                    <strong><?php echo htmlspecialchars(($freteEscolhido['company'] ?? '') . ' - ' . ($freteEscolhido['service'] ?? '')); ?></strong>
                </div>
            <?php endif; ?>

            <div class="checkout-total-box final">
                <span>Total</span>
                <strong>R$ <?php echo number_format($totalFinal, 2, ',', '.'); ?></strong>
            </div>
        </aside>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const cepInput = document.getElementById('cep');
    const endereco = document.getElementById('endereco');
    const bairro = document.getElementById('bairro');
    const cidade = document.getElementById('cidade');
    const estado = document.getElementById('estado');

    async function buscarCep(cep) {
        try {
            const response = await fetch('https://viacep.com.br/ws/' + cep + '/json/');
            const data = await response.json();

            if (data.erro) return;

            if (endereco) endereco.value = data.logradouro || '';
            if (bairro) bairro.value = data.bairro || '';
            if (cidade) cidade.value = data.localidade || '';
            if (estado) estado.value = data.uf || '';
        } catch (e) {
            console.log('Erro ao buscar CEP');
        }
    }

    if (cepInput) {
        cepInput.addEventListener('blur', function () {
            const cep = this.value.replace(/\D/g, '');
            if (cep.length === 8) {
                buscarCep(cep);
            }
        });

        const cepInicial = cepInput.value.replace(/\D/g, '');
        if (cepInicial.length === 8) {
            buscarCep(cepInicial);
        }
    }
});
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>