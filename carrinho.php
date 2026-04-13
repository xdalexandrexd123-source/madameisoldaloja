<?php
require_once __DIR__ . '/includes/config.php';

$page_title = 'Carrinho | ' . $site_name;

$carrinho = $_SESSION['carrinho'] ?? [];
if (!is_array($carrinho)) {
    $carrinho = [];
}

function preco_para_float($valor)
{
    $valor = (string)$valor;
    $valor = str_replace('.', '', $valor);
    $valor = str_replace(',', '.', $valor);
    return (float)$valor;
}

$totalProdutos = 0.0;

foreach ($carrinho as $item) {
    $preco_item = preco_para_float($item['preco'] ?? '0,00');
    $qtd_item = (int)($item['quantidade'] ?? 0);
    $totalProdutos += ($preco_item * $qtd_item);
}

$freteEscolhido = $_SESSION['frete_escolhido'] ?? null;
$freteAtual = is_array($freteEscolhido) ? (float)($freteEscolhido['price'] ?? 0) : null;
$totalAtual = $totalProdutos + ($freteAtual ?? 0);

include __DIR__ . '/includes/header.php';
?>

<style>
.cart-page-wrap { padding: 30px 0 50px; }
.cart-topo { margin-bottom: 24px; }
.cart-topo h1 { margin: 0 0 8px; font-size: 38px; }
.cart-topo p { margin: 0; color: #666; }

.cart-layout {
    display: grid;
    grid-template-columns: 1.2fr 0.8fr;
    gap: 24px;
    align-items: start;
}

.cart-lista { display: flex; flex-direction: column; gap: 16px; }

.cart-card {
    display: grid;
    grid-template-columns: 120px 1fr auto;
    gap: 16px;
    border: 1px solid #ececec;
    border-radius: 20px;
    background: #fff;
    padding: 16px;
    align-items: center;
}

.cart-card-img {
    width: 120px;
    height: 140px;
    border-radius: 16px;
    overflow: hidden;
    background: #f5f5f5;
    border: 1px solid #ececec;
}

.cart-card-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.cart-card-info h3 {
    margin: 0 0 6px;
    font-size: 22px;
    line-height: 1.2;
}

.cart-card-cat {
    font-size: 12px;
    color: #888;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 8px;
}

.cart-card-variacoes {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 8px;
}

.cart-variacao-badge {
    background: #f7f7f7;
    border: 1px solid #ececec;
    border-radius: 999px;
    padding: 6px 10px;
    font-size: 12px;
    color: #444;
    font-weight: 600;
}

.cart-card-preco-antigo {
    font-size: 13px;
    color: #999;
    text-decoration: line-through;
    margin-bottom: 4px;
}

.cart-card-preco {
    font-size: 22px;
    font-weight: 800;
    color: #111;
    margin-bottom: 6px;
}

.cart-card-qtd {
    color: #666;
    font-size: 14px;
}

.cart-card-side {
    text-align: right;
    display: flex;
    flex-direction: column;
    gap: 10px;
    align-items: flex-end;
}

.cart-card-subtotal {
    font-size: 22px;
    font-weight: 800;
    color: #111;
}

.cart-remove-form { margin: 0; }

.cart-resumo {
    border: 1px solid #ececec;
    border-radius: 20px;
    background: #fff;
    padding: 22px;
    position: sticky;
    top: 20px;
}

.cart-resumo h2 { margin: 0 0 16px; font-size: 28px; }

.cart-resumo-linha {
    display: flex;
    justify-content: space-between;
    gap: 14px;
    padding: 12px 0;
    border-bottom: 1px solid #f0f0f0;
    color: #555;
}

.cart-resumo-linha.total {
    font-size: 22px;
    font-weight: 800;
    color: #111;
    padding-top: 18px;
}

.cart-frete-gratis-alerta {
    background: #eefaf0;
    border: 1px solid #b7e1bf;
    color: #1f6d2e;
    padding: 12px 14px;
    border-radius: 14px;
    margin-top: 18px;
    font-size: 14px;
}

.cart-frete-box {
    margin-top: 18px;
    border: 1px solid #f0f0f0;
    border-radius: 16px;
    padding: 16px;
    background: #fafafa;
}

.cart-frete-box h3 {
    margin: 0 0 12px;
    font-size: 18px;
}

.cart-frete-form {
    display: grid;
    grid-template-columns: 1fr auto;
    gap: 10px;
}

.cart-frete-form input {
    min-height: 46px;
    border: 1px solid #ddd;
    border-radius: 12px;
    padding: 0 14px;
}

.cart-frete-options {
    display: flex;
    flex-direction: column;
    gap: 10px;
    margin-top: 14px;
}

.cart-frete-option {
    display: grid;
    grid-template-columns: auto 1fr auto;
    gap: 10px;
    align-items: center;
    border: 1px solid #ececec;
    border-radius: 14px;
    background: #fff;
    padding: 12px;
    cursor: pointer;
}

.cart-frete-option strong {
    display: block;
    font-size: 14px;
}

.cart-frete-option span {
    color: #666;
    font-size: 12px;
}

.cart-resumo-acoes {
    display: flex;
    flex-direction: column;
    gap: 12px;
    margin-top: 18px;
}

.cart-vazio {
    border: 1px dashed #ddd;
    border-radius: 20px;
    background: #fff;
    padding: 30px;
    text-align: center;
}

.cart-vazio h2 { margin: 0 0 8px; }
.cart-vazio p { margin: 0 0 18px; color: #666; }

@media (max-width: 980px) {
    .cart-layout { grid-template-columns: 1fr; }
    .cart-resumo { position: static; }
}

@media (max-width: 767px) {
    .cart-topo h1 { font-size: 30px; }
    .cart-card { grid-template-columns: 1fr; text-align: left; }
    .cart-card-img { width: 100%; height: 280px; }
    .cart-card-side { align-items: flex-start; text-align: left; }
    .cart-frete-form { grid-template-columns: 1fr; }
}
</style>

<div class="container cart-page-wrap">
    <div class="cart-topo">
        <h1>Seu carrinho</h1>
        <p>Revise seus produtos antes de finalizar a compra.</p>
    </div>

    <?php if (!empty($carrinho)): ?>
        <div class="cart-layout">
            <div class="cart-lista">
                <?php foreach ($carrinho as $index => $item): ?>
                    <?php
                    $preco_item = preco_para_float($item['preco'] ?? '0,00');
                    $preco_original = preco_para_float($item['preco_original'] ?? ($item['preco'] ?? '0,00'));
                    $qtd_item = (int)($item['quantidade'] ?? 1);
                    $subtotal = $preco_item * $qtd_item;
                    $promo_ativa = !empty($item['promocao_ativa']) && $preco_original > $preco_item;
                    ?>
                    <div class="cart-card">
                        <div class="cart-card-img">
                            <img src="<?php echo htmlspecialchars($item['imagem'] ?? '/assets/img/placeholder.jpg'); ?>" alt="<?php echo htmlspecialchars($item['nome'] ?? 'Produto'); ?>">
                        </div>

                        <div class="cart-card-info">
                            <div class="cart-card-cat"><?php echo htmlspecialchars($item['categoria'] ?? ''); ?></div>
                            <h3><?php echo htmlspecialchars($item['nome'] ?? ''); ?></h3>

                            <div class="cart-card-variacoes">
                                <?php if (!empty($item['cor'])): ?>
                                    <span class="cart-variacao-badge">Cor: <?php echo htmlspecialchars($item['cor']); ?></span>
                                <?php endif; ?>

                                <?php if (!empty($item['tamanho'])): ?>
                                    <span class="cart-variacao-badge">Tamanho: <?php echo htmlspecialchars($item['tamanho']); ?></span>
                                <?php endif; ?>
                            </div>

                            <?php if ($promo_ativa): ?>
                                <div class="cart-card-preco-antigo">R$ <?php echo number_format($preco_original, 2, ',', '.'); ?></div>
                            <?php endif; ?>

                            <div class="cart-card-preco">R$ <?php echo number_format($preco_item, 2, ',', '.'); ?></div>
                            <div class="cart-card-qtd">Quantidade: <?php echo $qtd_item; ?></div>
                        </div>

                        <div class="cart-card-side">
                            <div class="cart-card-subtotal">R$ <?php echo number_format($subtotal, 2, ',', '.'); ?></div>

                            <form action="/remover-carrinho.php" method="post" class="cart-remove-form">
                                <input type="hidden" name="index" value="<?php echo $index; ?>">
                                <button type="submit" class="btn btn-outline-dark">Remover</button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <aside class="cart-resumo">
                <h2>Resumo</h2>

                <div class="cart-resumo-linha">
                    <span>Itens</span>
                    <strong><?php echo count($carrinho); ?></strong>
                </div>

                <div class="cart-resumo-linha">
                    <span>Produtos</span>
                    <strong>R$ <span id="cartProdutosTotal"><?php echo number_format($totalProdutos, 2, ',', '.'); ?></span></strong>
                </div>

                <div class="cart-frete-gratis-alerta">
                    🚚 <strong>Frete grátis em Lucas do Rio Verde</strong>
                </div>

                <div class="cart-frete-box">
                    <h3>Calcular frete</h3>

                    <div class="cart-frete-form">
                        <input type="text" id="cartCep" placeholder="Digite seu CEP" value="<?php echo htmlspecialchars($_SESSION['cep_frete'] ?? ''); ?>">
                        <button type="button" class="btn btn-gold" id="btnCalcularFrete">Calcular</button>
                    </div>

                    <div id="cartFreteMessage" style="margin-top:10px; color:#666; font-size:14px;"></div>
                    <div class="cart-frete-options" id="cartFreteOptions"></div>
                </div>

                <div class="cart-resumo-linha">
                    <span>Frete</span>
                    <strong id="cartFreteValor">
                        <?php if ($freteEscolhido): ?>
                            <?php echo (float)$freteEscolhido['price'] === 0.0 ? 'Grátis' : 'R$ ' . number_format((float)$freteEscolhido['price'], 2, ',', '.'); ?>
                        <?php else: ?>
                            A calcular
                        <?php endif; ?>
                    </strong>
                </div>

                <div class="cart-resumo-linha total">
                    <span>Total</span>
                    <strong id="cartTotalFinal">
                        R$ <?php echo number_format($freteAtual !== null ? $totalAtual : $totalProdutos, 2, ',', '.'); ?>
                    </strong>
                </div>

                <div class="cart-resumo-acoes">
                    <a href="/checkout.php" class="btn btn-gold" style="width:100%;" id="btnCheckout">Finalizar compra</a>
                    <a href="/catalogo.php" class="btn btn-outline-dark" style="width:100%;">Continuar comprando</a>
                </div>
            </aside>
        </div>
    <?php else: ?>
        <div class="cart-vazio">
            <h2>Seu carrinho está vazio</h2>
            <p>Adicione produtos para continuar sua compra.</p>
            <a href="/catalogo.php" class="btn btn-gold">Ir para o catálogo</a>
        </div>
    <?php endif; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const btn = document.getElementById('btnCalcularFrete');
    const btnCheckout = document.getElementById('btnCheckout');
    const cepInput = document.getElementById('cartCep');
    const msg = document.getElementById('cartFreteMessage');
    const optionsBox = document.getElementById('cartFreteOptions');
    const freteValor = document.getElementById('cartFreteValor');
    const totalFinal = document.getElementById('cartTotalFinal');
    const produtosTotal = <?php echo json_encode((float)$totalProdutos); ?>;

    function formatBRL(value) {
        return 'R$ ' + value.toLocaleString('pt-BR', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    function atualizarTotal(frete) {
        const total = produtosTotal + frete;
        totalFinal.textContent = formatBRL(total);
        freteValor.textContent = frete === 0 ? 'Grátis' : formatBRL(frete);
    }

    function salvarFreteEscolhido(option, cep) {
        const payload = Object.assign({}, option, { cep: cep });

        return fetch('/salvar-frete-sessao.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        }).catch(() => {});
    }

    if (btn) {
        btn.addEventListener('click', async function () {
            const cep = (cepInput.value || '').replace(/\D/g, '');

            msg.style.color = '#666';
            msg.textContent = '';
            optionsBox.innerHTML = '';

            if (cep.length !== 8) {
                msg.style.color = 'red';
                msg.textContent = 'Informe um CEP válido com 8 números.';
                return;
            }

            msg.textContent = 'Buscando as melhores opções de entrega...';

            try {
                const response = await fetch('/calcular-frete.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },
                    body: 'cep=' + encodeURIComponent(cep)
                });

                const textoBruto = await response.text();

                let data = null;
                try {
                    data = JSON.parse(textoBruto);
                } catch (e) {
                    msg.style.color = 'red';
                    msg.textContent = 'Resposta inválida do servidor: ' + textoBruto;
                    return;
                }

                if (!data.success) {
                    msg.style.color = 'red';
                    msg.textContent = data.message || 'Erro ao calcular frete.';
                    return;
                }

                msg.style.color = '#666';
                msg.textContent = '';

                const options = Array.isArray(data.options) ? data.options : [];

                if (!options.length) {
                    msg.style.color = 'red';
                    msg.textContent = 'Nenhuma opção de frete encontrada.';
                    return;
                }

                optionsBox.innerHTML = options.map(function (opt, index) {
                    return `
                        <label class="cart-frete-option">
                            <input type="radio" name="frete_opcao" value="${index}" ${index === 0 ? 'checked' : ''}>
                            <div>
                                <strong>${opt.company} - ${opt.service}</strong>
                                <span>${opt.delivery_text}</span>
                            </div>
                            <div><strong>${opt.custom_price}</strong></div>
                        </label>
                    `;
                }).join('');

                const first = options[0];
                atualizarTotal(parseFloat(first.price || 0));
                await salvarFreteEscolhido(first, cep);

                const radios = optionsBox.querySelectorAll('input[type="radio"]');
                radios.forEach(function (radio, idx) {
                    radio.addEventListener('change', async function () {
                        const selected = options[idx];
                        atualizarTotal(parseFloat(selected.price || 0));
                        await salvarFreteEscolhido(selected, cep);
                    });
                });
            } catch (error) {
                msg.style.color = 'red';
                msg.textContent = 'Erro de conexão: ' + error.message;
            }
        });
    }

    if (btnCheckout) {
        btnCheckout.addEventListener('click', function (e) {
            const freteTexto = (freteValor.textContent || '').trim();

            if (freteTexto === '' || freteTexto === 'A calcular') {
                e.preventDefault();
                alert('Calcule o frete antes de finalizar a compra.');
            }
        });
    }
});
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>