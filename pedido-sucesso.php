<?php
require_once __DIR__ . '/includes/config.php';

$page_title = 'Pedido confirmado | ' . $site_name;
$pedido = $_SESSION['ultimo_pedido'] ?? null;

include __DIR__ . '/includes/header.php';
?>

<style>
.pedido-sucesso-wrap {
    padding: 40px 0 60px;
}

.pedido-sucesso-box {
    max-width: 760px;
    margin: 0 auto;
    border: 1px solid #ececec;
    border-radius: 24px;
    background: #fff;
    padding: 28px;
    text-align: center;
}

.pedido-sucesso-box h1 {
    margin: 0 0 12px;
    font-size: 36px;
}

.pedido-sucesso-box p {
    color: #666;
    line-height: 1.7;
}

.pedido-sucesso-resumo {
    margin-top: 24px;
    text-align: left;
    border: 1px solid #f0f0f0;
    border-radius: 18px;
    padding: 18px;
    background: #fafafa;
}

.pedido-sucesso-resumo div {
    display: flex;
    justify-content: space-between;
    gap: 16px;
    padding: 10px 0;
    border-bottom: 1px solid #ececec;
}

.pedido-sucesso-resumo div:last-child {
    border-bottom: none;
}

.pedido-sucesso-acoes {
    display: flex;
    gap: 12px;
    justify-content: center;
    flex-wrap: wrap;
    margin-top: 24px;
}
</style>

<div class="container pedido-sucesso-wrap">
    <div class="pedido-sucesso-box">
        <h1>Pedido confirmado</h1>

        <?php if ($pedido): ?>
            <p>Seu pedido foi recebido com sucesso. Em breve entraremos em contato com você para seguir com o atendimento.</p>

            <div class="pedido-sucesso-resumo">
                <div>
                    <span>Código do pedido</span>
                    <strong><?php echo htmlspecialchars($pedido['codigo'] ?? ''); ?></strong>
                </div>
                <div>
                    <span>Cliente</span>
                    <strong><?php echo htmlspecialchars($pedido['cliente'] ?? ''); ?></strong>
                </div>
                <div>
                    <span>Pagamento</span>
                    <strong><?php echo htmlspecialchars($pedido['pagamento'] ?? ''); ?></strong>
                </div>
                <div>
                    <span>Total</span>
                    <strong>R$ <?php echo htmlspecialchars($pedido['total'] ?? '0,00'); ?></strong>
                </div>
            </div>
        <?php else: ?>
            <p>Seu pedido foi concluído com sucesso.</p>
        <?php endif; ?>

        <div class="pedido-sucesso-acoes">
            <a href="/index.php" class="btn btn-gold">Voltar para a loja</a>
            <a href="/catalogo.php" class="btn btn-outline-dark">Continuar comprando</a>
        </div>
    </div>
</div>

<?php
unset($_SESSION['ultimo_pedido']);
include __DIR__ . '/includes/footer.php';
?>