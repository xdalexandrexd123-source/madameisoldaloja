<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/admin-auth.php';

$arquivo_pedidos = __DIR__ . '/../data/pedidos.json';

$pedidos = [];
if (file_exists($arquivo_pedidos)) {
    $json = file_get_contents($arquivo_pedidos);
    $pedidos = json_decode($json, true);
    if (!is_array($pedidos)) {
        $pedidos = [];
    }
}

$busca = trim($_GET['busca'] ?? '');
$statusFiltro = trim($_GET['status'] ?? '');

if ($busca !== '' || $statusFiltro !== '') {
    $pedidos = array_values(array_filter($pedidos, function ($pedido) use ($busca, $statusFiltro) {
        $texto = mb_strtolower(
            ($pedido['codigo'] ?? '') . ' ' .
            ($pedido['cliente'] ?? '') . ' ' .
            ($pedido['email'] ?? '') . ' ' .
            ($pedido['telefone'] ?? ''),
            'UTF-8'
        );

        if ($busca !== '' && mb_strpos($texto, mb_strtolower($busca, 'UTF-8')) === false) {
            return false;
        }

        if ($statusFiltro !== '' && ($pedido['status'] ?? '') !== $statusFiltro) {
            return false;
        }

        return true;
    }));
}

usort($pedidos, function ($a, $b) {
    return ((int)($b['id'] ?? 0)) <=> ((int)($a['id'] ?? 0));
});

$admin_page_title = 'Pedidos';
include __DIR__ . '/../includes/admin-layout-header.php';
?>

<style>
.admin-pedidos-filtros {
    display: grid;
    grid-template-columns: 1.2fr 0.8fr auto;
    gap: 12px;
    margin-bottom: 20px;
}

.admin-pedidos-filtros input,
.admin-pedidos-filtros select {
    width: 100%;
    min-height: 46px;
    border: 1px solid #ddd;
    border-radius: 12px;
    padding: 0 14px;
}

.admin-pedidos-lista {
    display: flex;
    flex-direction: column;
    gap: 18px;
}

.admin-pedido-card {
    border: 1px solid #ececec;
    border-radius: 20px;
    background: #fff;
    padding: 18px;
    box-shadow: 0 8px 24px rgba(0,0,0,0.04);
}

.admin-pedido-topo {
    display: flex;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
    margin-bottom: 16px;
}

.admin-pedido-topo h3 {
    margin: 0 0 6px;
    font-size: 24px;
}

.admin-pedido-meta {
    color: #666;
    font-size: 14px;
}

.admin-status-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 34px;
    padding: 8px 14px;
    border-radius: 999px;
    font-size: 13px;
    font-weight: 800;
    text-transform: uppercase;
}

.admin-status-novo { background: #fff3eb; color: #c95d1a; border: 1px solid #ffd8c2; }
.admin-status-andamento { background: #eef4ff; color: #2753b8; border: 1px solid #cfe0ff; }
.admin-status-enviado { background: #eefaf0; color: #1f6d2e; border: 1px solid #b7e1bf; }
.admin-status-cancelado { background: #fff1f1; color: #a11; border: 1px solid #f1b5b5; }

.admin-pedido-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 18px;
}

.admin-pedido-box {
    border: 1px solid #f0f0f0;
    border-radius: 16px;
    padding: 16px;
    background: #fafafa;
}

.admin-pedido-box h4 {
    margin: 0 0 12px;
    font-size: 18px;
}

.admin-pedido-box p {
    margin: 0 0 8px;
    color: #444;
    line-height: 1.6;
}

.admin-pedido-itens {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.admin-pedido-item {
    display: grid;
    grid-template-columns: 58px 1fr auto;
    gap: 12px;
    align-items: center;
    border: 1px solid #ececec;
    border-radius: 14px;
    padding: 10px;
    background: #fff;
}

.admin-pedido-item img {
    width: 58px;
    height: 70px;
    object-fit: cover;
    border-radius: 10px;
    background: #f5f5f5;
}

.admin-pedido-item strong {
    display: block;
    margin-bottom: 4px;
    font-size: 14px;
}

.admin-pedido-item span {
    display: block;
    color: #666;
    font-size: 12px;
}

.admin-pedido-total {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    padding-top: 14px;
    margin-top: 14px;
    border-top: 1px solid #ececec;
    font-size: 18px;
    font-weight: 800;
}

.admin-pedido-actions {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    margin-top: 16px;
}

@media (max-width: 900px) {
    .admin-pedidos-filtros {
        grid-template-columns: 1fr;
    }

    .admin-pedido-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<section class="admin-pro-content-section">
    <div class="admin-pro-panel">
        <div class="admin-list-header">
            <div>
                <h2>Pedidos da loja</h2>
                <p>Veja os pedidos recebidos, dados do cliente, frete e itens comprados.</p>
            </div>
        </div>

        <form method="get" class="admin-pedidos-filtros">
            <input type="text" name="busca" placeholder="Buscar por código, cliente, email ou telefone" value="<?php echo htmlspecialchars($busca); ?>">

            <select name="status">
                <option value="">Todos os status</option>
                <option value="novo" <?php echo $statusFiltro === 'novo' ? 'selected' : ''; ?>>Novo</option>
                <option value="andamento" <?php echo $statusFiltro === 'andamento' ? 'selected' : ''; ?>>Em andamento</option>
                <option value="enviado" <?php echo $statusFiltro === 'enviado' ? 'selected' : ''; ?>>Enviado</option>
                <option value="cancelado" <?php echo $statusFiltro === 'cancelado' ? 'selected' : ''; ?>>Cancelado</option>
            </select>

            <button type="submit" class="btn btn-gold">Filtrar</button>
        </form>

        <?php if (!empty($pedidos)): ?>
            <div class="admin-pedidos-lista">
                <?php foreach ($pedidos as $pedido): ?>
                    <?php
                    $status = $pedido['status'] ?? 'novo';
                    $statusClasse = 'admin-status-' . $status;
                    $itens = is_array($pedido['itens'] ?? null) ? $pedido['itens'] : [];
                    ?>
                    <div class="admin-pedido-card">
                        <div class="admin-pedido-topo">
                            <div>
                                <h3><?php echo htmlspecialchars($pedido['codigo'] ?? 'Pedido'); ?></h3>
                                <div class="admin-pedido-meta">
                                    Cliente: <?php echo htmlspecialchars($pedido['cliente'] ?? ''); ?> •
                                    Data: <?php echo htmlspecialchars($pedido['data'] ?? ''); ?>
                                </div>
                            </div>

                            <span class="admin-status-badge <?php echo htmlspecialchars($statusClasse); ?>">
                                <?php echo htmlspecialchars($status); ?>
                            </span>
                        </div>

                        <div class="admin-pedido-grid">
                            <div class="admin-pedido-box">
                                <h4>Dados do cliente</h4>
                                <p><strong>Nome:</strong> <?php echo htmlspecialchars($pedido['cliente'] ?? ''); ?></p>
                                <p><strong>E-mail:</strong> <?php echo htmlspecialchars($pedido['email'] ?? ''); ?></p>
                                <p><strong>Telefone:</strong> <?php echo htmlspecialchars($pedido['telefone'] ?? ''); ?></p>
                                <p><strong>CPF:</strong> <?php echo htmlspecialchars($pedido['cpf'] ?? ''); ?></p>
                                <p><strong>Pagamento:</strong> <?php echo htmlspecialchars($pedido['pagamento'] ?? ''); ?></p>
                            </div>

                            <div class="admin-pedido-box">
                                <h4>Entrega</h4>
                                <p><strong>CEP:</strong> <?php echo htmlspecialchars($pedido['cep'] ?? ''); ?></p>
                                <p><strong>Endereço:</strong> <?php echo htmlspecialchars($pedido['endereco'] ?? ''); ?>, <?php echo htmlspecialchars($pedido['numero'] ?? ''); ?></p>
                                <p><strong>Bairro:</strong> <?php echo htmlspecialchars($pedido['bairro'] ?? ''); ?></p>
                                <p><strong>Cidade/UF:</strong> <?php echo htmlspecialchars(($pedido['cidade'] ?? '') . ' / ' . ($pedido['estado'] ?? '')); ?></p>
                                <p><strong>Complemento:</strong> <?php echo htmlspecialchars($pedido['complemento'] ?? ''); ?></p>

                                <?php if (!empty($pedido['frete'])): ?>
                                    <p><strong>Frete:</strong>
                                        <?php echo htmlspecialchars(($pedido['frete']['empresa'] ?? '') . ' - ' . ($pedido['frete']['servico'] ?? '')); ?>
                                        (<?php echo htmlspecialchars($pedido['frete']['valor'] ?? '0,00'); ?>)
                                    </p>
                                    <p><strong>Prazo:</strong> <?php echo htmlspecialchars($pedido['frete']['prazo'] ?? ''); ?></p>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="admin-pedido-box" style="margin-top:18px;">
                            <h4>Itens do pedido</h4>

                            <div class="admin-pedido-itens">
                                <?php foreach ($itens as $item): ?>
                                    <?php
                                    $precoItem = $item['preco'] ?? '0,00';
                                    $qtdItem = (int)($item['quantidade'] ?? 1);
                                    ?>
                                    <div class="admin-pedido-item">
                                        <img src="<?php echo htmlspecialchars($item['imagem'] ?? '/assets/img/placeholder.jpg'); ?>" alt="<?php echo htmlspecialchars($item['nome'] ?? 'Produto'); ?>">

                                        <div>
                                            <strong><?php echo htmlspecialchars($item['nome'] ?? ''); ?></strong>
                                            <?php if (!empty($item['cor'])): ?>
                                                <span>Cor: <?php echo htmlspecialchars($item['cor']); ?></span>
                                            <?php endif; ?>
                                            <?php if (!empty($item['tamanho'])): ?>
                                                <span>Tamanho: <?php echo htmlspecialchars($item['tamanho']); ?></span>
                                            <?php endif; ?>
                                            <span>Quantidade: <?php echo $qtdItem; ?></span>
                                        </div>

                                        <div>
                                            <strong>R$ <?php echo htmlspecialchars($precoItem); ?></strong>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                            <div class="admin-pedido-total">
                                <span>Total do pedido</span>
                                <strong>R$ <?php echo htmlspecialchars($pedido['total'] ?? '0,00'); ?></strong>
                            </div>
                        </div>

                        <?php if (!empty($pedido['observacoes'])): ?>
                            <div class="admin-pedido-box" style="margin-top:18px;">
                                <h4>Observações</h4>
                                <p><?php echo nl2br(htmlspecialchars($pedido['observacoes'])); ?></p>
                            </div>
                        <?php endif; ?>

                        <div class="admin-pedido-actions">
                            <a href="/admin/alterar-status-pedido.php?id=<?php echo (int)($pedido['id'] ?? 0); ?>&status=andamento" class="admin-pro-top-btn">Marcar em andamento</a>
                            <a href="/admin/alterar-status-pedido.php?id=<?php echo (int)($pedido['id'] ?? 0); ?>&status=enviado" class="admin-pro-top-btn">Marcar enviado</a>
                            <a href="/admin/alterar-status-pedido.php?id=<?php echo (int)($pedido['id'] ?? 0); ?>&status=cancelado" class="admin-pro-top-btn admin-btn-danger">Cancelar pedido</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="admin-empty-state">
                <h3>Nenhum pedido encontrado</h3>
                <p>Assim que a loja receber pedidos, eles aparecerão aqui.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/../includes/admin-layout-footer.php'; ?>