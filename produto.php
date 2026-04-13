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

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$produtos = ler_json_site(__DIR__ . '/data/produtos.json', []);
$produto = null;

foreach ($produtos as $item) {
    if ((int)($item['id'] ?? 0) === $id && ($item['status'] ?? 'ativo') === 'ativo') {
        $produto = $item;
        break;
    }
}

if (!$produto) {
    http_response_code(404);
    $page_title = 'Produto não encontrado | ' . $site_name;
    include __DIR__ . '/includes/header.php';
    ?>
    <div class="container" style="padding:40px 0;">
        <h1>Produto não encontrado</h1>
        <p>Esse produto não existe ou está oculto no momento.</p>
    </div>
    <?php
    include __DIR__ . '/includes/footer.php';
    exit;
}

$page_title = ($produto['nome'] ?? 'Produto') . ' | ' . $site_name;

$galeria = [];
if (!empty($produto['galeria']) && is_array($produto['galeria'])) {
    foreach ($produto['galeria'] as $img) {
        $img = trim((string)$img);
        if ($img !== '') {
            $galeria[] = $img;
        }
    }
}
if (empty($galeria)) {
    $galeria[] = $produto['imagem'] ?? '/assets/img/placeholder.jpg';
}

$imagem_principal = $galeria[0] ?? '/assets/img/placeholder.jpg';

$preco = $produto['preco'] ?? '0,00';
$promo = !empty($produto['promocao_ativa']) && !empty($produto['preco_promocional']);
$preco_final = $promo ? $produto['preco_promocional'] : $preco;

$preco_float = (float) str_replace(',', '.', $preco_final);
$preco_pix = $preco_float * 0.90;
$preco_parcelado = $preco_float / 6;

$mensagem_erro = $_SESSION['carrinho_erro'] ?? '';
$mensagem_sucesso = $_SESSION['carrinho_sucesso'] ?? '';
unset($_SESSION['carrinho_erro'], $_SESSION['carrinho_sucesso']);

include __DIR__ . '/includes/header.php';
?>

<style>
.produto-page-wrap { padding: 28px 0 44px; }
.produto-breadcrumb { display:flex; flex-wrap:wrap; gap:8px; font-size:14px; color:#777; margin-bottom:24px; }
.produto-layout-site { display:grid; grid-template-columns:1.05fr 0.95fr; gap:38px; }
.produto-galeria-site { display:grid; grid-template-columns:84px 1fr; gap:14px; }
.produto-miniaturas-site { display:flex; flex-direction:column; gap:10px; }
.produto-miniaturas-site button { border:1px solid #ddd; border-radius:14px; overflow:hidden; background:#fff; padding:0; cursor:pointer; }
.produto-miniaturas-site button.active { border-color:#c7a441; }
.produto-miniaturas-site img { width:82px; height:98px; object-fit:cover; }
.produto-principal-site { position:relative; border:1px solid #ececec; border-radius:22px; overflow:hidden; background:#f6f6f6; }
.produto-principal-site img { width:100%; height:760px; object-fit:cover; }
.produto-info-site { display:flex; flex-direction:column; gap:18px; }
.produto-cat-site { color:#888; font-size:12px; letter-spacing:1.8px; text-transform:uppercase; }
.produto-titulo-site { margin:0; font-size:42px; line-height:1.08; }
.produto-curta-site { color:#666; font-size:16px; line-height:1.6; margin:0; }
.produto-preco-box-site { border:1px solid #ececec; border-radius:18px; background:#fff; padding:20px; }
.produto-price-site { font-size:42px; font-weight:800; margin-bottom:10px; }
.produto-pix-site { color:#2f6f46; font-size:18px; margin-bottom:6px; }
.produto-parcela-site { color:#555; font-size:15px; }
.produto-meta-site { display:grid; grid-template-columns:1fr 1fr; gap:12px; }
.produto-meta-card { border:1px solid #ececec; border-radius:14px; background:#fff; padding:14px; }
.produto-meta-card span { display:block; color:#777; font-size:13px; margin-bottom:6px; }
.produto-meta-card strong { font-size:18px; }
.produto-form-site { border:1px solid #ececec; border-radius:18px; background:#fff; padding:20px; display:flex; flex-direction:column; gap:18px; }
.produto-opcoes-site h3 { font-size:15px; margin:0 0 10px; }
.produto-cores-site, .produto-tamanhos-site { display:flex; flex-wrap:wrap; gap:10px; }
.produto-cores-site input, .produto-tamanhos-site input { display:none; }
.produto-cor-option span { width:34px; height:34px; display:inline-block; border-radius:50%; border:2px solid #fff; box-shadow:0 0 0 1px #d8d8d8; cursor:pointer; }
.produto-cor-option input:checked + span { box-shadow:0 0 0 2px #c7a441; transform:scale(1.08); }
.produto-tamanho-option span { min-width:48px; height:44px; padding:0 14px; display:inline-flex; align-items:center; justify-content:center; border:1px solid #ddd; border-radius:12px; background:#fff; cursor:pointer; font-weight:700; }
.produto-tamanho-option input:checked + span { background:#111; color:#fff; border-color:#111; }
.produto-qty-site { display:inline-flex; align-items:center; border:1px solid #ddd; border-radius:14px; overflow:hidden; width:fit-content; }
.produto-qty-site button { width:44px; height:44px; border:none; background:#f6f6f6; cursor:pointer; font-size:22px; }
.produto-qty-site input { width:64px; height:44px; border:none; text-align:center; }
.produto-alert { padding:14px 16px; border-radius:14px; font-size:14px; margin-bottom:14px; }
.produto-alert-erro { background:#fff1f1; color:#a11; border:1px solid #f1b5b5; }
.produto-alert-sucesso { background:#eefaf0; color:#1f6d2e; border:1px solid #b7e1bf; }
.produto-toast {
    position: fixed;
    top: 24px;
    right: 24px;
    z-index: 9999;
    background: #111;
    color: #fff;
    padding: 14px 18px;
    border-radius: 14px;
    box-shadow: 0 12px 28px rgba(0,0,0,0.18);
    font-size: 14px;
    opacity: 0;
    transform: translateY(-10px);
    transition: 0.25s;
}
.produto-toast.show { opacity: 1; transform: translateY(0); }
@media (max-width:1024px) { .produto-layout-site { grid-template-columns:1fr; } }
@media (max-width:767px) {
    .produto-galeria-site { grid-template-columns:1fr; }
    .produto-miniaturas-site { flex-direction:row; overflow-x:auto; }
    .produto-miniaturas-site img { width:72px; height:88px; }
    .produto-principal-site img { height:460px; }
    .produto-titulo-site { font-size:30px; }
    .produto-price-site { font-size:32px; }
    .produto-meta-site { grid-template-columns:1fr; }
    .produto-toast { left: 14px; right: 14px; top: 14px; }
}
</style>

<div class="container produto-page-wrap">
    <div class="produto-breadcrumb">
        <a href="/index.php">Início</a>
        <span>/</span>
        <a href="/catalogo.php">Catálogo</a>
        <span>/</span>
        <span><?php echo htmlspecialchars($produto['categoria'] ?? ''); ?></span>
    </div>

    <div class="produto-layout-site">
        <div class="produto-galeria-site">
            <div class="produto-miniaturas-site">
                <?php foreach ($galeria as $index => $img): ?>
                    <button type="button" class="<?php echo $index === 0 ? 'active' : ''; ?>" data-img="<?php echo htmlspecialchars($img); ?>">
                        <img src="<?php echo htmlspecialchars($img); ?>" alt="Miniatura">
                    </button>
                <?php endforeach; ?>
            </div>

            <div class="produto-principal-site">
                <img id="produtoImagemPrincipal" src="<?php echo htmlspecialchars($imagem_principal); ?>" alt="<?php echo htmlspecialchars($produto['nome'] ?? 'Produto'); ?>">
            </div>
        </div>

        <div class="produto-info-site">
            <div class="produto-cat-site"><?php echo htmlspecialchars($produto['categoria'] ?? ''); ?></div>
            <h1 class="produto-titulo-site"><?php echo htmlspecialchars($produto['nome'] ?? ''); ?></h1>
            <p class="produto-curta-site"><?php echo htmlspecialchars($produto['descricao_curta'] ?? ''); ?></p>

            <?php if ($mensagem_erro): ?>
                <div class="produto-alert produto-alert-erro"><?php echo htmlspecialchars($mensagem_erro); ?></div>
            <?php endif; ?>

            <div class="produto-preco-box-site">
                <div class="produto-price-site">R$ <?php echo htmlspecialchars($preco_final); ?></div>
                <div class="produto-pix-site"><strong>R$ <?php echo number_format($preco_pix, 2, ',', '.'); ?></strong> no PIX</div>
                <div class="produto-parcela-site">ou 6x de <strong>R$ <?php echo number_format($preco_parcelado, 2, ',', '.'); ?></strong> sem juros</div>
            </div>

            <div class="produto-meta-site">
                <div class="produto-meta-card">
                    <span>SKU</span>
                    <strong><?php echo htmlspecialchars($produto['sku'] ?? ''); ?></strong>
                </div>

                <div class="produto-meta-card">
                    <span>Estoque</span>
                    <strong><?php echo (int)($produto['estoque_total'] ?? 0); ?> unidade(s)</strong>
                </div>
            </div>

            <form action="/adicionar-carrinho.php" method="post" class="produto-form-site" id="produtoForm">
                <input type="hidden" name="id" value="<?php echo (int)($produto['id'] ?? 0); ?>">

                <?php if (!empty($produto['cores']) && is_array($produto['cores'])): ?>
                    <div class="produto-opcoes-site">
                        <h3>Cor</h3>
                        <div class="produto-cores-site">
                            <?php foreach ($produto['cores'] as $cor): ?>
                                <label class="produto-cor-option" title="<?php echo htmlspecialchars($cor['nome'] ?? ''); ?>">
                                    <input type="radio" name="cor" value="<?php echo htmlspecialchars($cor['nome'] ?? ''); ?>">
                                    <span style="background: <?php echo htmlspecialchars($cor['hex'] ?? '#ccc'); ?>;"></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if (!empty($produto['tamanhos']) && is_array($produto['tamanhos'])): ?>
                    <div class="produto-opcoes-site">
                        <h3>Tamanho</h3>
                        <div class="produto-tamanhos-site">
                            <?php foreach ($produto['tamanhos'] as $tam): ?>
                                <label class="produto-tamanho-option">
                                    <input type="radio" name="tamanho" value="<?php echo htmlspecialchars((string)$tam); ?>">
                                    <span><?php echo htmlspecialchars((string)$tam); ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="produto-opcoes-site">
                    <h3>Quantidade</h3>
                    <div class="produto-qty-site">
                        <button type="button" data-action="minus">-</button>
                        <input type="number" id="quantidadeProduto" name="quantidade" value="1" min="1">
                        <button type="button" data-action="plus">+</button>
                    </div>
                </div>

                <button type="submit" class="btn btn-gold" style="width:100%;">Adicionar ao carrinho</button>
            </form>
        </div>
    </div>
</div>

<div class="produto-toast" id="produtoToast"></div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const thumbs = document.querySelectorAll('.produto-miniaturas-site button');
    const principal = document.getElementById('produtoImagemPrincipal');
    const qtyInput = document.getElementById('quantidadeProduto');
    const qtyButtons = document.querySelectorAll('.produto-qty-site button');
    const form = document.getElementById('produtoForm');
    const toast = document.getElementById('produtoToast');

    function showToast(message) {
        if (!toast) return;
        toast.textContent = message;
        toast.classList.add('show');
        setTimeout(() => {
            toast.classList.remove('show');
        }, 3000);
    }

    <?php if ($mensagem_sucesso): ?>
    showToast(<?php echo json_encode($mensagem_sucesso); ?>);
    <?php endif; ?>

    thumbs.forEach(function(btn) {
        btn.addEventListener('click', function () {
            const novaImg = this.getAttribute('data-img');
            if (principal && novaImg) {
                principal.src = novaImg;
            }

            thumbs.forEach(function(item) {
                item.classList.remove('active');
            });

            this.classList.add('active');
        });
    });

    qtyButtons.forEach(function(btn) {
        btn.addEventListener('click', function () {
            let valor = parseInt(qtyInput.value || '1', 10);

            if (this.dataset.action === 'minus') {
                valor = Math.max(1, valor - 1);
            } else {
                valor = valor + 1;
            }

            qtyInput.value = valor;
        });
    });

    if (form) {
        form.addEventListener('submit', function (e) {
            const corInputs = form.querySelectorAll('input[name="cor"]');
            const tamInputs = form.querySelectorAll('input[name="tamanho"]');

            const temCor = corInputs.length > 0;
            const temTam = tamInputs.length > 0;

            const corSelecionada = form.querySelector('input[name="cor"]:checked');
            const tamSelecionado = form.querySelector('input[name="tamanho"]:checked');

            if (temCor && !corSelecionada) {
                e.preventDefault();
                showToast('Selecione uma cor antes de adicionar ao carrinho.');
                return;
            }

            if (temTam && !tamSelecionado) {
                e.preventDefault();
                showToast('Selecione um tamanho antes de adicionar ao carrinho.');
                return;
            }
        });
    }
});
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>