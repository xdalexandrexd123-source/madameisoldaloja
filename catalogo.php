<?php
require_once __DIR__ . '/includes/config.php';

function ler_json_site($arquivo, $padrao = []) {
    if (!file_exists($arquivo)) {
        return $padrao;
    }

    $dados = json_decode(file_get_contents($arquivo), true);
    return is_array($dados) ? $dados : $padrao;
}

$produtos = ler_json_site(__DIR__ . '/data/produtos.json', []);
$categorias = ler_json_site(__DIR__ . '/data/categorias.json', []);

$busca = trim($_GET['busca'] ?? '');
$categoria_filtro = trim($_GET['categoria'] ?? '');

$produtos = array_values(array_filter($produtos, function ($p) use ($busca, $categoria_filtro) {
    if (($p['status'] ?? 'ativo') !== 'ativo') {
        return false;
    }

    if ($categoria_filtro !== '' && ($p['categoria'] ?? '') !== $categoria_filtro) {
        return false;
    }

    if ($busca !== '') {
        $texto = mb_strtolower(
            ($p['nome'] ?? '') . ' ' .
            ($p['descricao_curta'] ?? '') . ' ' .
            ($p['descricao'] ?? '') . ' ' .
            ($p['categoria'] ?? ''),
            'UTF-8'
        );

        if (mb_strpos($texto, mb_strtolower($busca, 'UTF-8')) === false) {
            return false;
        }
    }

    return true;
}));

$page_title = 'Catálogo | ' . $site_name;
include __DIR__ . '/includes/header.php';
?>

<style>
.catalogo-wrap {
    padding: 28px 0 40px;
}

.catalogo-topo {
    display: flex;
    justify-content: space-between;
    gap: 18px;
    align-items: end;
    flex-wrap: wrap;
    margin-bottom: 22px;
}

.catalogo-topo h1 {
    margin: 0;
    font-size: 38px;
}

.catalogo-topo p {
    margin: 6px 0 0;
    color: #666;
}

.catalogo-filtros {
    display: grid;
    grid-template-columns: 1.4fr 1fr auto;
    gap: 12px;
    margin-bottom: 26px;
}

.catalogo-filtros input,
.catalogo-filtros select {
    width: 100%;
    min-height: 48px;
    border: 1px solid #ddd;
    border-radius: 12px;
    padding: 12px 14px;
}

.catalogo-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 20px;
}

.catalogo-card {
    border: 1px solid #ececec;
    border-radius: 20px;
    overflow: hidden;
    background: #fff;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.catalogo-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 28px rgba(0,0,0,0.08);
}

.catalogo-card-media {
    position: relative;
    aspect-ratio: 4 / 5;
    background: #f5f5f5;
}

.catalogo-card-media img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.catalogo-badge {
    position: absolute;
    top: 12px;
    left: 12px;
    background: #111;
    color: #fff;
    border-radius: 999px;
    padding: 8px 12px;
    font-size: 12px;
    font-weight: 700;
}

.catalogo-badge-sale {
    background: #d66a1f;
}

.catalogo-card-body {
    padding: 16px;
}

.catalogo-card-cat {
    font-size: 12px;
    text-transform: uppercase;
    letter-spacing: 1px;
    color: #888;
    margin-bottom: 8px;
}

.catalogo-card-title {
    margin: 0 0 8px;
    font-size: 20px;
    line-height: 1.25;
}

.catalogo-card-desc {
    color: #666;
    font-size: 14px;
    line-height: 1.5;
    margin: 0 0 12px;
}

.catalogo-old-price {
    color: #999;
    text-decoration: line-through;
    font-size: 14px;
    margin-bottom: 4px;
}

.catalogo-price {
    font-size: 24px;
    font-weight: 800;
    margin-bottom: 12px;
}

.catalogo-empty {
    padding: 30px 0;
    color: #666;
}

@media (max-width: 1024px) {
    .catalogo-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 767px) {
    .catalogo-topo h1 {
        font-size: 30px;
    }

    .catalogo-filtros {
        grid-template-columns: 1fr;
    }

    .catalogo-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
    }

    .catalogo-card-title {
        font-size: 17px;
    }

    .catalogo-price {
        font-size: 20px;
    }
}
</style>

<div class="container catalogo-wrap">
    <div class="catalogo-topo">
        <div>
            <h1>Catálogo</h1>
            <p>Encontre peças que combinam com o seu estilo.</p>
        </div>
    </div>

    <form class="catalogo-filtros" method="get">
        <input type="text" name="busca" placeholder="Buscar produto" value="<?php echo htmlspecialchars($busca); ?>">

        <select name="categoria">
            <option value="">Todas as categorias</option>
            <?php foreach ($categorias as $cat): ?>
                <option value="<?php echo htmlspecialchars($cat); ?>" <?php echo $categoria_filtro === $cat ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($cat); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button class="btn btn-gold" type="submit">Filtrar</button>
    </form>

    <?php if (!empty($produtos)): ?>
        <div class="catalogo-grid">
            <?php foreach ($produtos as $produto): ?>
                <?php
                $preco = $produto['preco'] ?? '0,00';
                $promo = !empty($produto['promocao_ativa']) && !empty($produto['preco_promocional']);
                $preco_final = $promo ? $produto['preco_promocional'] : $preco;
                ?>
                <article class="catalogo-card">
                    <a href="/produto.php?id=<?php echo (int)($produto['id'] ?? 0); ?>">
                        <div class="catalogo-card-media">
                            <img src="<?php echo htmlspecialchars($produto['imagem'] ?? '/assets/img/placeholder.jpg'); ?>" alt="<?php echo htmlspecialchars($produto['nome'] ?? 'Produto'); ?>">
                            <?php if (!empty($produto['lancamento'])): ?>
                                <span class="catalogo-badge">Lançamento</span>
                            <?php elseif ($promo): ?>
                                <span class="catalogo-badge catalogo-badge-sale">Promoção</span>
                            <?php endif; ?>
                        </div>
                    </a>

                    <div class="catalogo-card-body">
                        <div class="catalogo-card-cat"><?php echo htmlspecialchars($produto['categoria'] ?? ''); ?></div>

                        <h3 class="catalogo-card-title">
                            <a href="/produto.php?id=<?php echo (int)($produto['id'] ?? 0); ?>" style="color:inherit;">
                                <?php echo htmlspecialchars($produto['nome'] ?? ''); ?>
                            </a>
                        </h3>

                        <p class="catalogo-card-desc"><?php echo htmlspecialchars($produto['descricao_curta'] ?? ($produto['descricao'] ?? '')); ?></p>

                        <?php if ($promo): ?>
                            <div class="catalogo-old-price">R$ <?php echo htmlspecialchars($preco); ?></div>
                        <?php endif; ?>

                        <div class="catalogo-price">R$ <?php echo htmlspecialchars($preco_final); ?></div>

                        <a href="/produto.php?id=<?php echo (int)($produto['id'] ?? 0); ?>" class="btn btn-gold" style="width:100%;">Ver produto</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="catalogo-empty">
            Nenhum produto encontrado para esse filtro.
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>