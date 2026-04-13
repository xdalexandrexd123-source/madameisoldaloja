<?php
require_once __DIR__ . '/../includes/config.php';

$arquivo_cupons = __DIR__ . '/../data/cupons.json';

$cupons = [];
if (file_exists($arquivo_cupons)) {
    $json = file_get_contents($arquivo_cupons);
    $cupons = json_decode($json, true);
    if (!is_array($cupons)) {
        $cupons = [];
    }
}

$admin_page_title = 'Cupons';
include __DIR__ . '/../includes/admin-layout-header.php';
?>

<section class="admin-pro-content-section">
    <div class="admin-pro-panel">
        <div class="admin-pro-panel-header">
            <h2>Lista de cupons</h2>
        </div>

        <?php if (!empty($cupons)): ?>
            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Tipo</th>
                            <th>Valor</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cupons as $cupom): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($cupom['codigo'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars($cupom['tipo'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars($cupom['valor'] ?? ''); ?></td>
                                <td><?php echo !empty($cupom['ativo']) ? 'Ativo' : 'Inativo'; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p>Nenhum cupom cadastrado ainda.</p>
        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/../includes/admin-layout-footer.php'; ?>