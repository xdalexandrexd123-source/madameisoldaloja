<?php
require_once __DIR__ . '/../includes/config.php';

$arquivo_banners = __DIR__ . '/../data/banners.json';

$banners = [];
if (file_exists($arquivo_banners)) {
    $json = file_get_contents($arquivo_banners);
    $banners = json_decode($json, true);
    if (!is_array($banners)) {
        $banners = [];
    }
}

$admin_page_title = 'Banners';
include __DIR__ . '/../includes/admin-layout-header.php';
?>

<section class="admin-pro-content-section">
    <div class="admin-pro-panel">
        <div class="admin-pro-topbar-actions" style="justify-content: flex-end; margin-bottom: 18px;">
            <a href="/admin/banner-form.php" class="btn btn-gold">Novo banner</a>
        </div>

        <div class="admin-pro-panel-header">
            <h2>Lista de banners</h2>
        </div>

        <?php if (!empty($banners)): ?>
            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Ordem</th>
                            <th>Imagem</th>
                            <th>Título</th>
                            <th>Botão</th>
                            <th>Status</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($banners as $banner): ?>
                            <tr>
                                <td><?php echo (int)($banner['ordem'] ?? 0); ?></td>
                                <td>
                                    <img
                                        src="<?php echo htmlspecialchars($banner['imagem'] ?? '/assets/img/placeholder.jpg'); ?>"
                                        alt="Banner"
                                        class="admin-table-thumb"
                                    >
                                </td>
                                <td><?php echo htmlspecialchars($banner['titulo'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars($banner['botao_texto'] ?? ''); ?></td>
                                <td>
                                    <?php echo !empty($banner['ativo']) ? '<span style="color:green;font-weight:700;">Ativo</span>' : '<span style="color:#999;">Inativo</span>'; ?>
                                </td>
                                <td>
                                    <div class="admin-action-buttons">
                                        <a href="/admin/banner-form.php?id=<?php echo (int)($banner['id'] ?? 0); ?>" class="admin-pro-top-btn">Editar</a>
                                        <a href="/admin/toggle-banner.php?id=<?php echo (int)($banner['id'] ?? 0); ?>" class="admin-pro-top-btn"><?php echo !empty($banner['ativo']) ? 'Desativar' : 'Ativar'; ?></a>
                                        <a href="/admin/excluir-banner.php?id=<?php echo (int)($banner['id'] ?? 0); ?>" class="admin-pro-top-btn" style="border-color:#e74c3c;color:#e74c3c !important;">Excluir</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p>Nenhum banner cadastrado.</p>
        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/../includes/admin-layout-footer.php'; ?>