<?php
require_once __DIR__ . '/../includes/config.php';

$arquivo_config = __DIR__ . '/../data/configuracoes.json';

$configuracoes = [
    'whatsapp' => '',
    'instagram' => '',
    'email_loja' => '',
    'cidade_frete_gratis' => 'Lucas do Rio Verde',
    'barra_topo' => 'Pague em até 6x sem juros no cartão'
];

if (file_exists($arquivo_config)) {
    $json = file_get_contents($arquivo_config);
    $dados = json_decode($json, true);
    if (is_array($dados)) {
        $configuracoes = array_merge($configuracoes, $dados);
    }
}

$sucesso = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $configuracoes['whatsapp'] = trim($_POST['whatsapp'] ?? '');
    $configuracoes['instagram'] = trim($_POST['instagram'] ?? '');
    $configuracoes['email_loja'] = trim($_POST['email_loja'] ?? '');
    $configuracoes['cidade_frete_gratis'] = trim($_POST['cidade_frete_gratis'] ?? '');
    $configuracoes['barra_topo'] = trim($_POST['barra_topo'] ?? '');

    file_put_contents(
        $arquivo_config,
        json_encode($configuracoes, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
    );

    $sucesso = 'Configurações salvas com sucesso.';
}

$admin_page_title = 'Configurações';
include __DIR__ . '/../includes/admin-layout-header.php';
?>

<section class="admin-pro-content-section">
    <div class="admin-pro-panel">
        <div class="admin-pro-panel-header">
            <h2>Configurações da loja</h2>
        </div>

        <?php if ($sucesso): ?>
            <div class="alert-success"><?php echo htmlspecialchars($sucesso); ?></div>
        <?php endif; ?>

        <form method="post" class="admin-login-pro-form">
            <div class="form-group">
                <label for="whatsapp">WhatsApp</label>
                <input type="text" id="whatsapp" name="whatsapp" value="<?php echo htmlspecialchars($configuracoes['whatsapp']); ?>">
            </div>

            <div class="form-group">
                <label for="instagram">Instagram</label>
                <input type="text" id="instagram" name="instagram" value="<?php echo htmlspecialchars($configuracoes['instagram']); ?>">
            </div>

            <div class="form-group">
                <label for="email_loja">E-mail da loja</label>
                <input type="text" id="email_loja" name="email_loja" value="<?php echo htmlspecialchars($configuracoes['email_loja']); ?>">
            </div>

            <div class="form-group">
                <label for="cidade_frete_gratis">Cidade com frete grátis</label>
                <input type="text" id="cidade_frete_gratis" name="cidade_frete_gratis" value="<?php echo htmlspecialchars($configuracoes['cidade_frete_gratis']); ?>">
            </div>

            <div class="form-group">
                <label for="barra_topo">Texto da barra do topo</label>
                <input type="text" id="barra_topo" name="barra_topo" value="<?php echo htmlspecialchars($configuracoes['barra_topo']); ?>">
            </div>

            <button type="submit" class="btn btn-gold">Salvar configurações</button>
        </form>
    </div>
</section>

<?php include __DIR__ . '/../includes/admin-layout-footer.php'; ?>