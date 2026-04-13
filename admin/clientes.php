<?php
require_once __DIR__ . '/../includes/config.php';

$arquivo_clientes = __DIR__ . '/../data/clientes.json';

$clientes = [];
if (file_exists($arquivo_clientes)) {
    $json = file_get_contents($arquivo_clientes);
    $clientes = json_decode($json, true);
    if (!is_array($clientes)) {
        $clientes = [];
    }
}

$admin_page_title = 'Clientes';
include __DIR__ . '/../includes/admin-layout-header.php';
?>

<section class="admin-pro-content-section">
    <div class="admin-pro-panel">
        <div class="admin-pro-panel-header">
            <h2>Lista de clientes</h2>
        </div>

        <?php if (!empty($clientes)): ?>
            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nome</th>
                            <th>E-mail</th>
                            <th>Telefone</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($clientes as $cliente): ?>
                            <tr>
                                <td><?php echo (int)($cliente['id'] ?? 0); ?></td>
                                <td><?php echo htmlspecialchars($cliente['nome'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars($cliente['email'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars($cliente['telefone'] ?? '-'); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p>Nenhum cliente cadastrado ainda.</p>
        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/../includes/admin-layout-footer.php'; ?>