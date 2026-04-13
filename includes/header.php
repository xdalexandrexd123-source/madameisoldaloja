<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/config.php';

if (!isset($page_title)) {
    $page_title = $site_name;
}

$cart_count = 0;
if (!empty($_SESSION['carrinho'])) {
    foreach ($_SESSION['carrinho'] as $item) {
        $cart_count += (int)($item['quantidade'] ?? 0);
    }
}

$cliente_logado = !empty($_SESSION['cliente_logado']);
$cliente_nome = $_SESSION['cliente_nome'] ?? '';
$extra_css_files = $extra_css_files ?? [];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title); ?></title>
    <link rel="stylesheet" href="/assets/css/style.css?v=9001">
    <link rel="stylesheet" href="/assets/css/header-icons.css?v=1002">
    <?php foreach ($extra_css_files as $css_file): ?>
        <link rel="stylesheet" href="<?php echo htmlspecialchars($css_file); ?>">
    <?php endforeach; ?>
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>

<div class="announcement-bar">
    <div class="container">
        <div class="announcement-slider" id="announcement-slider">
            <span class="announcement-item active">Pague em até 6x sem juros no Cartão de Crédito</span>
            <span class="announcement-item">Frete grátis para Lucas do Rio Verde</span>
            <span class="announcement-item">Atendimento rápido pelo WhatsApp</span>
            <span class="announcement-item">Novidades toda semana na boutique</span>
        </div>
    </div>
</div>

<header class="site-header">
    <div class="topbar">
        <div class="container">

            <div class="header-desktop">
                <a href="/index.php" class="logo" aria-label="Madame Isolda Boutique">
                    <img src="/assets/img/logo.png" alt="Madame Isolda Boutique" class="site-logo">
                </a>

                <div class="search-wrapper">
                    <form action="/catalogo.php" method="get" class="search-box" autocomplete="off">
                        <input
                            type="text"
                            name="busca"
                            id="search-input"
                            placeholder="O que está buscando hoje?"
                            value="<?php echo htmlspecialchars($_GET['busca'] ?? ''); ?>"
                        >
                        <button type="submit" aria-label="Buscar">
                            <i data-lucide="search"></i>
                        </button>
                    </form>
                    <div id="search-suggestions" class="search-suggestions"></div>
                </div>

                <nav class="main-nav">
                    <a href="/index.php">Home</a>
                    <a href="/catalogo.php">Catálogo</a>
                    <a href="/sobre.php">Sobre</a>
                    <a href="/contato.php">Contato</a>
                </nav>

                <div class="top-actions">
                    <?php if ($cliente_logado): ?>
                        <a href="/favoritos.php" class="header-icon-link header-icon-favorites" aria-label="Favoritos" title="Favoritos">
                            <i data-lucide="heart"></i>
                            <span class="header-icon-text">favoritos</span>
                        </a>

                        <a href="/minha-conta.php" class="header-icon-link header-icon-account" aria-label="Minha conta" title="Minha conta">
                            <i data-lucide="user"></i>
                            <span class="header-icon-text">Olá, <?php echo htmlspecialchars($cliente_nome); ?></span>
                        </a>

                        <a href="/logout.php" class="header-text-link">Sair</a>
                    <?php else: ?>
                        <a href="/login.php" class="header-icon-link header-icon-account" aria-label="Entrar" title="Entrar">
                            <i data-lucide="user"></i>
                            <span class="header-icon-text">Entrar</span>
                        </a>

                        <a href="/registro.php" class="header-text-link">Criar conta</a>
                    <?php endif; ?>

                    <a href="/carrinho.php" class="cart-icon header-icon-link" aria-label="Carrinho" title="Carrinho">
                        <i data-lucide="shopping-bag"></i>
                        <span class="header-icon-text">Carrinho</span>
                        <span class="cart-count"><?php echo $cart_count; ?></span>
                    </a>
                </div>
            </div>

            <div class="header-mobile">
                <div class="mobile-top-row">
                    <a href="/index.php" class="logo" aria-label="Madame Isolda Boutique">
                        <img src="/assets/img/logo.png" alt="Madame Isolda Boutique" class="site-logo mobile-logo">
                    </a>

                    <div class="mobile-header-icons">
                        <a href="/favoritos.php" class="mobile-icon-link" aria-label="Favoritos">
                            <i data-lucide="heart"></i>
                        </a>

                        <a href="/carrinho.php" class="mobile-icon-link mobile-cart-link-icon" aria-label="Carrinho">
                            <i data-lucide="shopping-bag"></i>
                            <span class="cart-count mobile-cart-count"><?php echo $cart_count; ?></span>
                        </a>

                        <button class="menu-toggle" id="menu-toggle" type="button" aria-label="Abrir menu" aria-expanded="false">
                            <span></span>
                            <span></span>
                            <span></span>
                        </button>
                    </div>
                </div>

                <div class="mobile-search-row">
                    <div class="search-wrapper mobile-search-wrapper">
                        <form action="/catalogo.php" method="get" class="search-box" autocomplete="off">
                            <input
                                type="text"
                                name="busca"
                                id="search-input-mobile"
                                placeholder="O que está buscando hoje?"
                                value="<?php echo htmlspecialchars($_GET['busca'] ?? ''); ?>"
                            >
                            <button type="submit" aria-label="Buscar">
                                <i data-lucide="search"></i>
                            </button>
                        </form>
                        <div id="search-suggestions-mobile" class="search-suggestions"></div>
                    </div>
                </div>

                <div class="mobile-menu" id="mobile-menu">
                    <nav class="mobile-nav">
                        <a href="/index.php">Home</a>
                        <a href="/catalogo.php">Catálogo</a>
                        <a href="/sobre.php">Sobre</a>
                        <a href="/contato.php">Contato</a>

                        <?php if ($cliente_logado): ?>
                            <a href="/favoritos.php">Favoritos</a>
                            <a href="/minha-conta.php">Olá, <?php echo htmlspecialchars($cliente_nome); ?></a>
                            <a href="/logout.php">Sair</a>
                        <?php else: ?>
                            <a href="/login.php">Entrar</a>
                            <a href="/registro.php">Criar conta</a>
                        <?php endif; ?>

                        <a href="/carrinho.php" class="mobile-cart-link">
                            Carrinho (<?php echo $cart_count; ?>)
                        </a>
                    </nav>
                </div>
            </div>

        </div>
    </div>
</header>

<main>
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (window.lucide) {
        lucide.createIcons();
    }

    const items = document.querySelectorAll('.announcement-item');
    let current = 0;

    if (items.length > 1) {
        setInterval(function () {
            items[current].classList.remove('active');
            current = (current + 1) % items.length;
            items[current].classList.add('active');
        }, 3000);
    }

    function initSearch(inputId, boxId) {
        const input = document.getElementById(inputId);
        const suggestionsBox = document.getElementById(boxId);
        let timeout = null;

        if (!input || !suggestionsBox) return;

        function hideSuggestions() {
            suggestionsBox.innerHTML = '';
            suggestionsBox.style.display = 'none';
        }

        function showSuggestions(items) {
            if (!items.length) {
                hideSuggestions();
                return;
            }

            suggestionsBox.innerHTML = items.map(function (item) {
                return `
                    <a href="/produto.php?id=${item.id}" class="search-suggestion-item">
                        <img src="${item.imagem}" alt="${item.nome}">
                        <div class="search-suggestion-info">
                            <strong>${item.nome}</strong>
                            <span>${item.categoria}</span>
                        </div>
                        <div class="search-suggestion-price">R$ ${item.preco}</div>
                    </a>
                `;
            }).join('');

            suggestionsBox.style.display = 'block';
        }

        input.addEventListener('input', function () {
            const termo = input.value.trim();

            clearTimeout(timeout);

            if (termo.length < 2) {
                hideSuggestions();
                return;
            }

            timeout = setTimeout(function () {
                fetch('/buscar-sugestoes.php?busca=' + encodeURIComponent(termo))
                    .then(res => res.json())
                    .then(data => showSuggestions(Array.isArray(data) ? data : []))
                    .catch(() => hideSuggestions());
            }, 250);
        });

        document.addEventListener('click', function (e) {
            if (!suggestionsBox.contains(e.target) && e.target !== input) {
                hideSuggestions();
            }
        });
    }

    initSearch('search-input', 'search-suggestions');
    initSearch('search-input-mobile', 'search-suggestions-mobile');

    const menuToggle = document.getElementById('menu-toggle');
    const mobileMenu = document.getElementById('mobile-menu');

    if (menuToggle && mobileMenu) {
        menuToggle.addEventListener('click', function () {
            const isActive = mobileMenu.classList.toggle('active');
            menuToggle.classList.toggle('active', isActive);
            menuToggle.setAttribute('aria-expanded', isActive ? 'true' : 'false');
        });
    }
});
</script>