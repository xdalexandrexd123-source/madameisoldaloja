<?php
require_once __DIR__ . '/admin-auth.php';
require_once __DIR__ . '/config.php';

if (!isset($admin_page_title) || trim((string)$admin_page_title) === '') {
    $admin_page_title = 'Painel Admin';
}

$admin_usuario_nome = $_SESSION['admin_usuario'] ?? 'Administrador';
$pagina_atual = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($admin_page_title); ?> | <?php echo htmlspecialchars($site_name); ?></title>
    <link rel="stylesheet" href="/assets/css/admin.css?v=<?php echo time(); ?>">
</head>
<body>
<section class="admin-pro-page">
    <div class="admin-pro-layout">
        <aside class="admin-pro-sidebar">
            <div class="admin-pro-brand">
                <div class="admin-pro-brand-logo">MI</div>
                <div>
                    <strong>Madame Isolda</strong>
                    <span>Painel administrativo</span>
                </div>
            </div>

            <nav class="admin-pro-nav">
                <a href="/admin/dashboard.php" class="<?php echo $pagina_atual === 'dashboard.php' ? 'active' : ''; ?>">Dashboard</a>
                <a href="/admin/produtos.php" class="<?php echo in_array($pagina_atual, ['produtos.php', 'produto-form.php'], true) ? 'active' : ''; ?>">Produtos</a>
                <a href="/admin/banners.php" class="<?php echo in_array($pagina_atual, ['banners.php', 'banner-form.php'], true) ? 'active' : ''; ?>">Banners</a>
                <a href="/admin/pedidos.php" class="<?php echo $pagina_atual === 'pedidos.php' ? 'active' : ''; ?>">Pedidos</a>
                <a href="/admin/clientes.php" class="<?php echo $pagina_atual === 'clientes.php' ? 'active' : ''; ?>">Clientes</a>
                <a href="/admin/cupons.php" class="<?php echo $pagina_atual === 'cupons.php' ? 'active' : ''; ?>">Cupons</a>
                <a href="/admin/configuracoes.php" class="<?php echo $pagina_atual === 'configuracoes.php' ? 'active' : ''; ?>">Configurações</a>
            </nav>

            <div class="admin-pro-sidebar-footer">
                <p>Logado como</p>
                <strong><?php echo htmlspecialchars($admin_usuario_nome); ?></strong>
                <a href="/admin/logout.php" class="admin-pro-logout-link">Sair</a>
            </div>
        </aside>

        <main class="admin-pro-main">
            <header class="admin-pro-topbar">
                <div>
                    <h1><?php echo htmlspecialchars($admin_page_title); ?></h1>
                    <p>Gerencie sua loja com mais controle e organização.</p>
                </div>

                <div class="admin-pro-topbar-actions">
                    <a href="/index.php" target="_blank" class="admin-pro-top-btn">Ver loja</a>
                    <a href="/admin/logout.php" class="admin-pro-top-btn admin-pro-top-btn-dark">Sair</a>
                </div>
            </header>