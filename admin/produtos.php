<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/admin-auth.php';

$arquivo_produtos = __DIR__ . '/../data/produtos.json';

$produtos = [];
if (file_exists($arquivo_produtos)) {
    $json = file_get_contents($arquivo_produtos);
    $produtos = json_decode($json, true);
    if (!is_array($produtos)) {
        $produtos = [];
    }
}

$admin_page_title = 'Produtos';
include __DIR__ . '/../includes/admin-layout-header.php';
?>

<section class="admin-pro-content-section">
    <div class="admin-pro-panel">
        <div class="admin-list-header">
            <div>
                <h2>Lista de produtos</h2>
                <p>Gerencie o catálogo da loja, promoções e variações.</p>
            </div>

            <a href="/admin/produto-form.php" class="btn btn-gold">Novo produto</a>
        </div>

        <?php if (!empty($produtos)): ?>
            <div class="admin-products-list">
                <?php foreach ($produtos as $produto): ?>
                    <?php
                    $id = (int)($produto['id'] ?? 0);
                    $nome = trim((string)($produto['nome'] ?? ''));
                    $categoria = trim((string)($produto['categoria'] ?? ''));
                    $imagem = trim((string)($produto['imagem'] ?? '/assets/img/placeholder.jpg'));
                    $preco = trim((string)($produto['preco'] ?? '0,00'));
                    $promocao_ativa = !empty($produto['promocao_ativa']);
                    $preco_promocional = trim((string)($produto['preco_promocional'] ?? ''));
                    $tamanhos = is_array($produto['tamanhos'] ?? null) ? $produto['tamanhos'] : [];
                    $cores = is_array($produto['cores'] ?? null) ? $produto['cores'] : [];
                    ?>
                    <div class="admin-product-card">
                        <div class="admin-product-card-media">
                            <img
                                src="<?php echo htmlspecialchars($imagem); ?>"
                                alt="<?php echo htmlspecialchars($nome); ?>"
                                class="admin-product-thumb"
                                onerror="this.src='/assets/img/placeholder.jpg';"
                            >
                        </div>

                        <div class="admin-product-card-body">
                            <div class="admin-product-top">
                                <div>
                                    <div class="admin-product-id">#<?php echo $id; ?></div>
                                    <h3><?php echo htmlspecialchars($nome); ?></h3>
                                    <div class="admin-product-category"><?php echo htmlspecialchars($categoria); ?></div>
                                </div>

                                <div class="admin-product-badges">
                                    <?php if ($promocao_ativa && $preco_promocional !== ''): ?>
                                        <span class="admin-badge admin-badge-sale">Promoção</span>
                                    <?php endif; ?>

                                    <?php if (!empty($tamanhos)): ?>
                                        <span class="admin-badge">Tam. <?php echo count($tamanhos); ?></span>
                                    <?php endif; ?>

                                    <?php if (!empty($cores)): ?>
                                        <span class="admin-badge">Cores <?php echo count($cores); ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="admin-product-meta-grid">
                                <div class="admin-meta-box">
                                    <span>Preço normal</span>
                                    <strong>R$ <?php echo htmlspecialchars($preco); ?></strong>
                                </div>

                                <div class="admin-meta-box">
                                    <span>Preço promocional</span>
                                    <strong>
                                        <?php if ($promocao_ativa && $preco_promocional !== ''): ?>
                                            R$ <?php echo htmlspecialchars($preco_promocional); ?>
                                        <?php else: ?>
                                            —
                                        <?php endif; ?>
                                    </strong>
                                </div>
                            </div>

                            <?php if (!empty($tamanhos)): ?>
                                <div class="admin-mini-line">
                                    <span class="admin-mini-label">Tamanhos:</span>
                                    <div class="admin-mini-tags">
                                        <?php foreach ($tamanhos as $tam): ?>
                                            <span><?php echo htmlspecialchars((string)$tam); ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <?php if (!empty($cores)): ?>
                                <div class="admin-mini-line">
                                    <span class="admin-mini-label">Cores:</span>
                                    <div class="admin-color-preview-list">
                                        <?php foreach ($cores as $cor): ?>
                                            <?php
                                            $nome_cor = trim((string)($cor['nome'] ?? ''));
                                            $hex_cor = trim((string)($cor['hex'] ?? '#cccccc'));
                                            ?>
                                            <span
                                                class="admin-color-preview"
                                                title="<?php echo htmlspecialchars($nome_cor); ?>"
                                                style="background: <?php echo htmlspecialchars($hex_cor); ?>;"
                                            ></span>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <div class="admin-product-actions-row">
                                <a href="/admin/produto-form.php?id=<?php echo $id; ?>" class="admin-pro-top-btn">Editar</a>

                                <a
                                    href="/admin/excluir-produto.php?id=<?php echo $id; ?>"
                                    class="admin-pro-top-btn admin-btn-danger"
                                    onclick="return confirm('Tem certeza que deseja excluir este produto?');"
                                >
                                    Excluir
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="admin-empty-state">
                <h3>Nenhum produto cadastrado</h3>
                <p>Comece criando seu primeiro produto para aparecer no catálogo da loja.</p>
                <a href="/admin/produto-form.php" class="btn btn-gold">Cadastrar produto</a>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/../includes/admin-layout-footer.php'; ?>