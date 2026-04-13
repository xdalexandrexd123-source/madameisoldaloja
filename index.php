<?php
require_once __DIR__ . '/includes/config.php';

$page_title = 'Home | ' . $site_name;
$extra_css_files = ['/assets/css/home.css?v=1001'];

function ler_json_home($arquivo, $padrao = [])
{
    if (!file_exists($arquivo)) {
        return $padrao;
    }

    $conteudo = file_get_contents($arquivo);
    $dados = json_decode($conteudo, true);

    return is_array($dados) ? $dados : $padrao;
}

function preco_para_float_home($valor)
{
    $valor = (string)$valor;
    $valor = str_replace('.', '', $valor);
    $valor = str_replace(',', '.', $valor);
    return (float)$valor;
}

function preco_formatado_home($valor)
{
    return number_format((float)$valor, 2, ',', '.');
}

$banners = ler_json_home(__DIR__ . '/data/banners.json', []);
$produtos = ler_json_home(__DIR__ . '/data/produtos.json', []);

$banners_ativos = array_values(array_filter($banners, function ($banner) {
    return !isset($banner['ativo']) || (int)$banner['ativo'] === 1;
}));

usort($banners_ativos, function ($a, $b) {
    return ((int)($a['ordem'] ?? 999)) <=> ((int)($b['ordem'] ?? 999));
});

$produtos_ativos = array_values(array_filter($produtos, function ($produto) {
    return !isset($produto['ativo']) || (int)$produto['ativo'] === 1;
}));

$produtos_destaque = array_slice($produtos_ativos, 0, 8);

include __DIR__ . '/includes/header.php';
?>

<?php if (!empty($banners_ativos)): ?>
<section class="home-hero-full">
    <div class="home-hero-shell">
        <div class="hero-slider" id="hero-slider">
            <?php foreach ($banners_ativos as $index => $banner): ?>
                <?php
                $titulo = trim($banner['titulo'] ?? 'Coleção em destaque');
                $subtitulo = trim($banner['subtitulo'] ?? 'Boutique feminina premium');
                $descricao = trim($banner['descricao'] ?? 'Peças selecionadas para mulheres que valorizam estilo, presença e sofisticação.');
                $botao = trim($banner['botao'] ?? 'Ver coleção');
                $link = trim($banner['link'] ?? '/catalogo.php');
                $imagem = trim($banner['imagem'] ?? '');
                $background = $imagem !== '' ? "background-image:url('" . htmlspecialchars($imagem, ENT_QUOTES) . "');" : "background:#111;";
                ?>
                <div class="hero-slide <?php echo $index === 0 ? 'active' : ''; ?>" style="<?php echo $background; ?>">
                    <div class="hero-slide-content">
                        <div class="container">
                            <div class="hero-kicker"><?php echo htmlspecialchars($subtitulo); ?></div>
                            <h1><?php echo htmlspecialchars($titulo); ?></h1>
                            <p class="hero-text"><?php echo htmlspecialchars($descricao); ?></p>
                            <div class="hero-actions">
                                <a href="<?php echo htmlspecialchars($link); ?>" class="btn btn-gold"><?php echo htmlspecialchars($botao); ?></a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>

            <?php if (count($banners_ativos) > 1): ?>
                <div class="hero-dots" id="hero-dots">
                    <?php foreach ($banners_ativos as $index => $banner): ?>
                        <button type="button" class="hero-dot <?php echo $index === 0 ? 'active' : ''; ?>" data-slide="<?php echo $index; ?>"></button>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="home-section">
    <div class="container">
        <div class="home-section-header">
            <div class="home-section-title">
                <h2>Destaques da loja</h2>
                <p>Peças selecionadas para valorizar a sua presença.</p>
            </div>

            <a href="/catalogo.php" class="btn btn-outline-dark home-btn-catalogo">Ver catálogo</a>
        </div>

        <?php if (!empty($produtos_destaque)): ?>
            <div class="home-produtos-grid">
                <?php foreach ($produtos_destaque as $produto): ?>
                    <?php
                    $id = (int)($produto['id'] ?? 0);
                    $nome = trim($produto['nome'] ?? 'Produto');
                    $categoria = trim($produto['categoria'] ?? 'Coleção');
                    $descricao = trim($produto['descricao'] ?? '');
                    $descricao_curta = mb_substr($descricao, 0, 80, 'UTF-8');
                    if (mb_strlen($descricao, 'UTF-8') > 80) {
                        $descricao_curta .= '...';
                    }

                    $imagem = trim($produto['imagem'] ?? '');
                    $preco_normal = preco_para_float_home($produto['preco'] ?? '0,00');
                    $promocao_ativa = !empty($produto['promocao_ativa']);
                    $preco_promocional = preco_para_float_home($produto['preco_promocional'] ?? '0,00');
                    $preco_final = ($promocao_ativa && $preco_promocional > 0) ? $preco_promocional : $preco_normal;
                    $preco_pix = $preco_final * 0.95;
                    ?>
                    <article class="home-produto-card">
                        <a href="/produto.php?id=<?php echo $id; ?>" class="home-produto-link">
                            <div class="home-produto-media">
                                <?php if ($promocao_ativa): ?>
                                    <span class="home-produto-badge">Promoção</span>
                                <?php endif; ?>

                                <?php if ($imagem !== ''): ?>
                                    <img src="<?php echo htmlspecialchars($imagem); ?>" alt="<?php echo htmlspecialchars($nome); ?>" loading="lazy">
                                <?php else: ?>
                                    <img src="/assets/img/placeholder.jpg" alt="<?php echo htmlspecialchars($nome); ?>" loading="lazy">
                                <?php endif; ?>
                            </div>

                            <div class="home-produto-body">
                                <div class="home-produto-categoria"><?php echo htmlspecialchars($categoria); ?></div>
                                <h3 class="home-produto-titulo"><?php echo htmlspecialchars($nome); ?></h3>

                                <?php if ($descricao_curta !== ''): ?>
                                    <p class="home-produto-descricao"><?php echo htmlspecialchars($descricao_curta); ?></p>
                                <?php else: ?>
                                    <p class="home-produto-descricao">Elegância, sofisticação e estilo para compor seu look.</p>
                                <?php endif; ?>

                                <div class="home-produto-precos">
                                    <?php if ($promocao_ativa && $preco_promocional > 0 && $preco_normal > $preco_promocional): ?>
                                        <span class="home-produto-preco-antigo">R$ <?php echo preco_formatado_home($preco_normal); ?></span>
                                    <?php endif; ?>

                                    <span class="home-produto-preco">R$ <?php echo preco_formatado_home($preco_final); ?></span>
                                    <span class="home-produto-preco-pix">ou R$ <?php echo preco_formatado_home($preco_pix); ?> no PIX</span>
                                </div>
                            </div>

                            <div class="home-produto-footer">
                                <span class="btn btn-gold">Ver produto</span>
                            </div>
                        </a>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="home-empty-box">
                Nenhum produto em destaque cadastrado ainda.
            </div>
        <?php endif; ?>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const slides = document.querySelectorAll('#hero-slider .hero-slide');
    const dots = document.querySelectorAll('#hero-dots .hero-dot');
    let current = 0;
    let interval = null;

    function showSlide(index) {
        slides.forEach((slide, i) => {
            slide.classList.toggle('active', i === index);
        });

        dots.forEach((dot, i) => {
            dot.classList.toggle('active', i === index);
        });

        current = index;
    }

    function nextSlide() {
        const next = (current + 1) % slides.length;
        showSlide(next);
    }

    if (slides.length > 1) {
        interval = setInterval(nextSlide, 5000);

        dots.forEach((dot) => {
            dot.addEventListener('click', function () {
                const index = parseInt(this.getAttribute('data-slide'), 10);
                showSlide(index);

                if (interval) {
                    clearInterval(interval);
                    interval = setInterval(nextSlide, 5000);
                }
            });
        });
    }
});
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>