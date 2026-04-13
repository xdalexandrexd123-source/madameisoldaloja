<?php
require_once __DIR__ . '/includes/config.php';

if (empty($_SESSION['pedido'])) {
    header('Location: /index.php');
    exit;
}

$pedido = $_SESSION['pedido'];

$page_title = "Pedido confirmado | " . $site_name;
include __DIR__ . '/includes/header.php';
?>

<section class="checkout-page">
    <div class="container">
        <div class="success-box">
            <h1>Pedido confirmado</h1>
            <p>Obrigado pela sua compra. Seu pedido foi recebido com sucesso.</p>

            <div class="pedido-info">
                <p><strong>Código do pedido:</strong> <?php echo htmlspecialchars($pedido['codigo']); ?></p>
                <p><strong>Cliente:</strong> <?php echo htmlspecialchars($pedido['cliente']['nome']); ?></p>
                <p><strong>E-mail:</strong> <?php echo htmlspecialchars($pedido['cliente']['email']); ?></p>
                <p><strong>Forma de pagamento:</strong> <?php echo $pedido['pagamento'] === 'pix' ? 'Pix' : 'Cartão'; ?></p>
                <?php if (!empty($pedido['frete'])): ?>
                    <p><strong>Frete:</strong> <?php echo htmlspecialchars($pedido['frete']['tipo']); ?></p>
                <?php endif; ?>
                <p><strong>Total:</strong> R$ <?php echo number_format((float)$pedido['total'], 2, ',', '.'); ?></p>
                <?php if (!empty($pedido['cliente_logado'])): ?>
                    <p><strong>Conta vinculada:</strong> Sim</p>
                <?php endif; ?>
            </div>

            <div class="hero-actions">
                <a href="/index.php" class="btn btn-gold">Voltar para a loja</a>
                <a href="https://wa.me/<?php echo $whatsapp_number; ?>" target="_blank" class="btn btn-outline-dark">Falar no WhatsApp</a>
            </div>
        </div>
    </div>
</section>

<?php
unset($_SESSION['carrinho']);
unset($_SESSION['pedido']);
include __DIR__ . '/includes/footer.php';
?>