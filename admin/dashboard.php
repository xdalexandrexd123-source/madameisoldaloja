<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/admin-auth.php';

function ler_json_admin($arquivo) {
    if (!file_exists($arquivo)) {
        return [];
    }

    $dados = json_decode(file_get_contents($arquivo), true);
    return is_array($dados) ? $dados : [];
}

$produtos = ler_json_admin(__DIR__ . '/../data/produtos.json');
$banners = ler_json_admin(__DIR__ . '/../data/banners.json');
$pedidos = ler_json_admin(__DIR__ . '/../data/pedidos.json');
$clientes = ler_json_admin(__DIR__ . '/../data/clientes.json');
$cupons = ler_json_admin(__DIR__ . '/../data/cupons.json');

$admin_page_title = 'Dashboard';
include __DIR__ . '/../includes/admin-layout-header.php';
?>

<section class="admin-pro-content-section">
    <div class="admin-pro-cards">
        <div class="admin-pro-card">
            <span>Produtos</span>
            <strong><?php echo count($produtos); ?></strong>
            <small>Total cadastrado</small>
        </div>

        <div class="admin-pro-card">
            <span>Banners</span>
            <strong><?php echo count($banners); ?></strong>
            <small>Home e campanhas</small>
        </div>

        <div class="admin-pro-card">
            <span>Clientes</span>
            <strong><?php echo count($clientes); ?></strong>
            <small>Contas criadas</small>
        </div>

        <div class="admin-pro-card">
            <span>Pedidos</span>
            <strong><?php echo count($pedidos); ?></strong>
            <small>Movimento da loja</small>
        </div>

        <div class="admin-pro-card">
            <span>Cupons</span>
            <strong><?php echo count($cupons); ?></strong>
            <small>Promoções ativas</small>
        </div>
    </div>

    <div class="admin-pro-grid">
        <div class="admin-pro-panel">
            <div class="admin-pro-panel-header">
                <h2>Ações rápidas</h2>
            </div>

            <div class="admin-pro-actions">
                <a href="/admin/produto-form.php" class="admin-pro-action-box">
                    <strong>Novo produto</strong>
                    <span>Cadastre uma nova peça</span>
                </a>

                <a href="/admin/banner-form.php" class="admin-pro-action-box">
                    <strong>Novo banner</strong>
                    <span>Atualize a home da loja</span>
                </a>

                <a href="/admin/produtos.php" class="admin-pro-action-box">
                    <strong>Gerenciar produtos</strong>
                    <span>Editar ou revisar catálogo</span>
                </a>

                <a href="/admin/banners.php" class="admin-pro-action-box">
                    <strong>Gerenciar banners</strong>
                    <span>Organize campanhas visuais</span>
                </a>
            </div>
        </div>

        <div class="admin-pro-panel">
            <div class="admin-pro-panel-header">
                <h2>Resumo da loja</h2>
            </div>

            <div class="admin-pro-summary-list">
                <div class="admin-pro-summary-item">
                    <span>Status do painel</span>
                    <strong>Online</strong>
                </div>
                <div class="admin-pro-summary-item">
                    <span>Última sessão</span>
                    <strong><?php echo date('d/m/Y H:i'); ?></strong>
                </div>
                <div class="admin-pro-summary-item">
                    <span>Loja</span>
                    <strong><?php echo htmlspecialchars($site_name); ?></strong>
                </div>
                <div class="admin-pro-summary-item">
                    <span>Base atual</span>
                    <strong>JSON / PHP puro</strong>
                </div>
            </div>
        </div>
    </div>

    <div class="admin-pro-panel">
        <div class="admin-pro-panel-header">
            <h2>Próximos módulos</h2>
        </div>

        <div class="admin-pro-tags">
            <span>Produtos avançados</span>
            <span>Banners profissionais</span>
            <span>Pedidos</span>
            <span>Clientes</span>
            <span>Cupons</span>
            <span>Configurações</span>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../includes/admin-layout-footer.php'; ?>