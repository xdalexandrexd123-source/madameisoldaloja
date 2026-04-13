<?php
require_once __DIR__ . '/../includes/config.php';

if (empty($_SESSION['cliente_logado'])) {
    header('Location: /cliente/login.php');
    exit;
}

$cliente_id = $_SESSION['cliente_id'] ?? null;
$arquivo_pedidos = __DIR__ . '/../data/pedidos.json';
$pedidos = [];

if (file_exists($arquivo_pedidos)) {
    $json = file_get_contents($arquivo_pedidos);
    $pedidos = json_decode($json, true);
    if (!is_array($pedidos)) {
        $pedidos = [];
    }
}

$meus_pedidos = array_values(array_filter($pedidos, function ($pedido) use ($cliente_id) {
    return isset($pedido['cliente_id']) && (int)$pedido['cliente_id'] === (int)$cliente_id;
}));

$meus_pedidos = array_reverse($meus_pedidos);

$page_title = "Minha conta | " . $site_name;
include __DIR__ . '/../includes/header.php';
?>

<section class="auth-page">
    <div class="container">
        <div class="auth-box">
            <h1>Minha conta</h1>

            <p><strong>Nome:</strong> <?php echo htmlspecialchars($_SESSION['cliente_nome']); ?></p>
            <p><strong>E-mail:</strong> <?php echo htmlspecialchars($_SESSION['cliente_email']); ?></p>

            <hr style="margin: 25px 0; border: 0; border-top: 1px solid #ececec;">

            <h2 style="margin-bottom: 16px;">Meus pedidos</h2>

            <?php if (!empty($meus_pedidos)): ?>
                <div class="checkout-items">
                    <?php foreach ($meus_pedidos as $pedido): ?>
                        <div class="checkout-item" style="align-items: flex-start;">
                            <div>
                                <strong><?php echo htmlspecialchars($pedido['codigo']); ?></strong>
                                <p>Status: <?php echo htmlspecialchars($pedido['status'] ?? 'Recebido'); ?></p>
                                <p>Data: <?php echo htmlspecialchars($pedido['criado_em'] ?? ''); ?></p>
                                <p>Itens: <?php echo count($pedido['itens'] ?? []); ?></p>
                            </div>
                            <div>
                                <strong>R$ <?php echo number_format((float)($pedido['total'] ?? 0), 2, ',', '.'); ?></strong>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p>Você ainda não fez nenhum pedido.</p>
            <?php endif; ?>

            <div class="admin-actions" style="margin-top:20px;">
                <a href="/cliente/logout.php" class="btn btn-outline-dark">Sair</a>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>