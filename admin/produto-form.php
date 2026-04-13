<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/admin-auth.php';

$arquivo_produtos = __DIR__ . '/../data/produtos.json';
$arquivo_categorias = __DIR__ . '/../data/categorias.json';
$pasta_upload = __DIR__ . '/../assets/img/produtos';

if (!is_dir($pasta_upload)) {
    mkdir($pasta_upload, 0775, true);
}

function ler_json_admin($arquivo, $padrao = []) {
    if (!file_exists($arquivo)) {
        return $padrao;
    }

    $dados = json_decode(file_get_contents($arquivo), true);
    return is_array($dados) ? $dados : $padrao;
}

function gerar_slug_produto($texto) {
    $texto = mb_strtolower(trim($texto), 'UTF-8');
    $map = [
        'á'=>'a','à'=>'a','ã'=>'a','â'=>'a','ä'=>'a',
        'é'=>'e','è'=>'e','ê'=>'e','ë'=>'e',
        'í'=>'i','ì'=>'i','î'=>'i','ï'=>'i',
        'ó'=>'o','ò'=>'o','õ'=>'o','ô'=>'o','ö'=>'o',
        'ú'=>'u','ù'=>'u','û'=>'u','ü'=>'u',
        'ç'=>'c','ñ'=>'n'
    ];
    $texto = strtr($texto, $map);
    $texto = preg_replace('/[^a-z0-9]+/', '-', $texto);
    $texto = trim($texto, '-');
    return $texto !== '' ? $texto : 'produto';
}

function salvar_json_admin($arquivo, $dados) {
    file_put_contents($arquivo, json_encode($dados, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

$produtos = ler_json_admin($arquivo_produtos, []);
$categorias = ler_json_admin($arquivo_categorias, ['Vestidos', 'Blusas', 'Conjuntos', 'Acessórios']);

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$editando = false;

$produto = [
    'id' => '',
    'nome' => '',
    'slug' => '',
    'sku' => '',
    'categoria' => '',
    'status' => 'ativo',
    'destaque' => false,
    'lancamento' => false,
    'preco' => '',
    'promocao_ativa' => false,
    'preco_promocional' => '',
    'estoque_total' => '0',
    'descricao_curta' => '',
    'descricao' => '',
    'tabela_medidas' => '',
    'imagem' => '/assets/img/placeholder.jpg',
    'galeria' => [],
    'tamanhos' => [],
    'cores' => []
];

if ($id > 0) {
    foreach ($produtos as $item) {
        if ((int)($item['id'] ?? 0) === $id) {
            $produto = array_merge($produto, $item);
            $editando = true;
            break;
        }
    }
}

$tamanhos_padrao = ['PP', 'P', 'M', 'G', 'GG', 'XG', '34', '36', '38', '40', '42', '44', '46'];

$cores_padrao = [
    ['nome' => 'Preto', 'hex' => '#000000'],
    ['nome' => 'Branco', 'hex' => '#FFFFFF'],
    ['nome' => 'Off White', 'hex' => '#F5F1E8'],
    ['nome' => 'Bege', 'hex' => '#F5F5DC'],
    ['nome' => 'Nude', 'hex' => '#E3BC9A'],
    ['nome' => 'Marrom', 'hex' => '#7A5230'],
    ['nome' => 'Caramelo', 'hex' => '#B87333'],
    ['nome' => 'Cinza', 'hex' => '#808080'],
    ['nome' => 'Azul Marinho', 'hex' => '#1E2A44'],
    ['nome' => 'Azul', 'hex' => '#1E3A8A'],
    ['nome' => 'Verde', 'hex' => '#2E7D32'],
    ['nome' => 'Oliva', 'hex' => '#6B8E23'],
    ['nome' => 'Rosa', 'hex' => '#E91E63'],
    ['nome' => 'Vermelho', 'hex' => '#D32F2F'],
    ['nome' => 'Bordô', 'hex' => '#6D071A'],
    ['nome' => 'Lilás', 'hex' => '#B8A9D9'],
    ['nome' => 'Amarelo', 'hex' => '#FBC02D']
];

$cores_selecionadas = [];
if (!empty($produto['cores']) && is_array($produto['cores'])) {
    foreach ($produto['cores'] as $cor) {
        $cores_selecionadas[] = ($cor['nome'] ?? '') . '|' . ($cor['hex'] ?? '');
    }
}

$erro = '';
$sucesso = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_post = isset($_POST['id']) ? (int) $_POST['id'] : 0;

    $nome = trim($_POST['nome'] ?? '');
    $slug = trim($_POST['slug'] ?? '');
    $sku = trim($_POST['sku'] ?? '');
    $categoria = trim($_POST['categoria'] ?? '');
    $status = trim($_POST['status'] ?? 'ativo');
    $destaque = isset($_POST['destaque']);
    $lancamento = isset($_POST['lancamento']);
    $preco = trim($_POST['preco'] ?? '');
    $promocao_ativa = isset($_POST['promocao_ativa']);
    $preco_promocional = trim($_POST['preco_promocional'] ?? '');
    $estoque_total = trim($_POST['estoque_total'] ?? '0');
    $descricao_curta = trim($_POST['descricao_curta'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');
    $tabela_medidas = trim($_POST['tabela_medidas'] ?? '');
    $imagem_atual = trim($_POST['imagem_atual'] ?? '/assets/img/placeholder.jpg');
    $galeria_atual = isset($_POST['galeria_atual']) && is_array($_POST['galeria_atual']) ? array_values($_POST['galeria_atual']) : [];
    $remover_galeria = isset($_POST['remover_galeria']) && is_array($_POST['remover_galeria']) ? $_POST['remover_galeria'] : [];
    $tamanhos = isset($_POST['tamanhos']) && is_array($_POST['tamanhos']) ? array_values($_POST['tamanhos']) : [];
    $cores_raw = isset($_POST['cores']) && is_array($_POST['cores']) ? array_values($_POST['cores']) : [];

    if ($nome === '') {
        $erro = 'Informe o nome do produto.';
    } elseif ($categoria === '') {
        $erro = 'Selecione a categoria.';
    } elseif ($preco === '' || !preg_match('/^\d+(,\d{2})$/', $preco)) {
        $erro = 'Informe o preço no formato 189,90.';
    } elseif (!in_array($status, ['ativo', 'oculto'], true)) {
        $erro = 'Status inválido.';
    } elseif ($estoque_total === '' || !ctype_digit($estoque_total)) {
        $erro = 'Informe um estoque total válido.';
    } elseif ($descricao_curta === '') {
        $erro = 'Informe a descrição curta.';
    } elseif ($descricao === '') {
        $erro = 'Informe a descrição completa.';
    }

    if ($erro === '' && $promocao_ativa) {
        if ($preco_promocional === '' || !preg_match('/^\d+(,\d{2})$/', $preco_promocional)) {
            $erro = 'Informe o preço promocional no formato 149,90.';
        } else {
            $preco_normal_float = (float) str_replace(',', '.', $preco);
            $preco_promo_float = (float) str_replace(',', '.', $preco_promocional);

            if ($preco_promo_float >= $preco_normal_float) {
                $erro = 'O preço promocional deve ser menor que o preço normal.';
            }
        }
    }

    if ($slug === '') {
        $slug = gerar_slug_produto($nome);
    } else {
        $slug = gerar_slug_produto($slug);
    }

    if ($sku === '') {
        $base_id = $id_post > 0 ? $id_post : (count($produtos) > 0 ? max(array_column($produtos, 'id')) + 1 : 1);
        $sku = 'PROD-' . str_pad((string)$base_id, 4, '0', STR_PAD_LEFT);
    }

    $cores_selecionadas = $cores_raw;
    $cores = [];
    foreach ($cores_raw as $item_cor) {
        $dados_cor = explode('|', $item_cor);
        $nome_cor = trim($dados_cor[0] ?? '');
        $hex_cor = trim($dados_cor[1] ?? '');

        if ($nome_cor !== '' && preg_match('/^#([A-Fa-f0-9]{6})$/', $hex_cor)) {
            $cores[] = [
                'nome' => $nome_cor,
                'hex' => $hex_cor
            ];
        }
    }

    $imagem_final = $imagem_atual !== '' ? $imagem_atual : '/assets/img/placeholder.jpg';

    if (
        $erro === '' &&
        isset($_FILES['imagem_principal']) &&
        $_FILES['imagem_principal']['error'] !== UPLOAD_ERR_NO_FILE
    ) {
        if ($_FILES['imagem_principal']['error'] !== UPLOAD_ERR_OK) {
            $erro = 'Erro ao enviar a imagem principal.';
        } else {
            $nome_original = $_FILES['imagem_principal']['name'];
            $tmp = $_FILES['imagem_principal']['tmp_name'];
            $extensao = strtolower(pathinfo($nome_original, PATHINFO_EXTENSION));

            if (!in_array($extensao, ['jpg', 'jpeg', 'png', 'webp'], true)) {
                $erro = 'Imagem principal: envie JPG, JPEG, PNG ou WEBP.';
            } else {
                $novo_nome = 'produto_' . time() . '_' . mt_rand(1000, 9999) . '.' . $extensao;
                $destino = $pasta_upload . '/' . $novo_nome;

                if (move_uploaded_file($tmp, $destino)) {
                    $imagem_final = '/assets/img/produtos/' . $novo_nome;
                } else {
                    $erro = 'Não foi possível salvar a imagem principal.';
                }
            }
        }
    }

    $galeria_final = [];
    foreach ($galeria_atual as $img_existente) {
        if (!in_array($img_existente, $remover_galeria, true)) {
            $galeria_final[] = $img_existente;
        }
    }

    if ($erro === '' && isset($_FILES['galeria']) && !empty($_FILES['galeria']['name'][0])) {
        $total = count($_FILES['galeria']['name']);

        for ($i = 0; $i < $total; $i++) {
            if ($_FILES['galeria']['error'][$i] !== UPLOAD_ERR_OK) {
                continue;
            }

            $nome_original = $_FILES['galeria']['name'][$i];
            $tmp = $_FILES['galeria']['tmp_name'][$i];
            $extensao = strtolower(pathinfo($nome_original, PATHINFO_EXTENSION));

            if (!in_array($extensao, ['jpg', 'jpeg', 'png', 'webp'], true)) {
                continue;
            }

            $novo_nome = 'galeria_' . time() . '_' . mt_rand(1000, 9999) . '_' . $i . '.' . $extensao;
            $destino = $pasta_upload . '/' . $novo_nome;

            if (move_uploaded_file($tmp, $destino)) {
                $galeria_final[] = '/assets/img/produtos/' . $novo_nome;
            }
        }
    }

    if (empty($galeria_final)) {
        $galeria_final[] = $imagem_final;
    }

    if ($erro === '') {
        $novo_id = $id_post > 0
            ? $id_post
            : ((count($produtos) > 0 ? max(array_column($produtos, 'id')) : 0) + 1);

        $novo_produto = [
            'id' => $novo_id,
            'nome' => $nome,
            'slug' => $slug,
            'sku' => $sku,
            'categoria' => $categoria,
            'status' => $status,
            'destaque' => $destaque,
            'lancamento' => $lancamento,
            'preco' => $preco,
            'promocao_ativa' => $promocao_ativa,
            'preco_promocional' => $promocao_ativa ? $preco_promocional : '',
            'estoque_total' => $estoque_total,
            'descricao_curta' => $descricao_curta,
            'descricao' => $descricao,
            'tabela_medidas' => $tabela_medidas,
            'imagem' => $imagem_final,
            'galeria' => array_values($galeria_final),
            'tamanhos' => array_values($tamanhos),
            'cores' => array_values($cores)
        ];

        if ($id_post > 0) {
            foreach ($produtos as $index => $item) {
                if ((int)($item['id'] ?? 0) === $id_post) {
                    $produtos[$index] = $novo_produto;
                    break;
                }
            }
            $sucesso = 'Produto atualizado com sucesso.';
        } else {
            $produtos[] = $novo_produto;
            $sucesso = 'Produto criado com sucesso.';
        }

        salvar_json_admin($arquivo_produtos, array_values($produtos));
        $produto = $novo_produto;
        $editando = true;
    } else {
        $produto = [
            'id' => $id_post,
            'nome' => $nome,
            'slug' => $slug,
            'sku' => $sku,
            'categoria' => $categoria,
            'status' => $status,
            'destaque' => $destaque,
            'lancamento' => $lancamento,
            'preco' => $preco,
            'promocao_ativa' => $promocao_ativa,
            'preco_promocional' => $preco_promocional,
            'estoque_total' => $estoque_total,
            'descricao_curta' => $descricao_curta,
            'descricao' => $descricao,
            'tabela_medidas' => $tabela_medidas,
            'imagem' => $imagem_final,
            'galeria' => $galeria_final,
            'tamanhos' => $tamanhos,
            'cores' => $cores
        ];
    }
}

$admin_page_title = $editando ? 'Editar produto' : 'Novo produto';
include __DIR__ . '/../includes/admin-layout-header.php';
?>

<section class="admin-pro-content-section">
    <?php if ($erro): ?>
        <div class="alert-error"><?php echo htmlspecialchars($erro); ?></div>
    <?php endif; ?>

    <?php if ($sucesso): ?>
        <div class="alert-success"><?php echo htmlspecialchars($sucesso); ?></div>
    <?php endif; ?>

    <form action="" method="post" enctype="multipart/form-data" id="form-produto-admin" class="admin-product-modern-form">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars((string)$produto['id']); ?>">
        <input type="hidden" name="imagem_atual" value="<?php echo htmlspecialchars($produto['imagem']); ?>">

        <div class="admin-product-grid">
            <div class="admin-product-left">
                <div class="admin-pro-panel">
                    <div class="admin-pro-panel-header">
                        <h2>Informações principais</h2>
                    </div>

                    <div class="form-group">
                        <label for="nome">Nome do produto</label>
                        <input type="text" id="nome" name="nome" value="<?php echo htmlspecialchars($produto['nome']); ?>" required>
                    </div>

                    <div class="admin-form-2col">
                        <div class="form-group">
                            <label for="slug">Slug</label>
                            <input type="text" id="slug" name="slug" placeholder="gerado automaticamente" value="<?php echo htmlspecialchars($produto['slug']); ?>">
                        </div>

                        <div class="form-group">
                            <label for="sku">SKU / Código interno</label>
                            <input type="text" id="sku" name="sku" placeholder="Ex.: PROD-0001" value="<?php echo htmlspecialchars($produto['sku']); ?>">
                        </div>
                    </div>

                    <div class="admin-form-2col">
                        <div class="form-group">
                            <label for="categoria">Categoria</label>
                            <select id="categoria" name="categoria" required>
                                <option value="">Selecione</option>
                                <?php foreach ($categorias as $cat): ?>
                                    <option value="<?php echo htmlspecialchars($cat); ?>" <?php echo ($produto['categoria'] ?? '') === $cat ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($cat); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="status">Status do produto</label>
                            <select id="status" name="status" required>
                                <option value="ativo" <?php echo ($produto['status'] ?? 'ativo') === 'ativo' ? 'selected' : ''; ?>>Ativo</option>
                                <option value="oculto" <?php echo ($produto['status'] ?? '') === 'oculto' ? 'selected' : ''; ?>>Oculto</option>
                            </select>
                        </div>
                    </div>

                    <div class="admin-form-2col">
                        <div class="form-group">
                            <label for="preco">Preço normal</label>
                            <input type="text" id="preco" name="preco" placeholder="Ex.: 189,90" value="<?php echo htmlspecialchars($produto['preco']); ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="estoque_total">Estoque total</label>
                            <input type="number" id="estoque_total" name="estoque_total" min="0" value="<?php echo htmlspecialchars((string)($produto['estoque_total'] ?? '0')); ?>" required>
                        </div>
                    </div>

                    <div class="admin-form-2col">
                        <div class="form-group">
                            <label class="admin-inline-check">
                                <input type="checkbox" name="destaque" <?php echo !empty($produto['destaque']) ? 'checked' : ''; ?>>
                                <span>Produto em destaque</span>
                            </label>
                        </div>

                        <div class="form-group">
                            <label class="admin-inline-check">
                                <input type="checkbox" name="lancamento" <?php echo !empty($produto['lancamento']) ? 'checked' : ''; ?>>
                                <span>Marcar como lançamento</span>
                            </label>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="descricao_curta">Descrição curta</label>
                        <textarea id="descricao_curta" name="descricao_curta" placeholder="Texto curto para catálogo e resumo" required><?php echo htmlspecialchars($produto['descricao_curta']); ?></textarea>
                    </div>

                    <div class="form-group">
                        <label for="descricao">Descrição completa</label>
                        <textarea id="descricao" name="descricao" placeholder="Descrição detalhada da peça" required><?php echo htmlspecialchars($produto['descricao']); ?></textarea>
                    </div>

                    <div class="form-group">
                        <label for="tabela_medidas">Tabela de medidas</label>
                        <textarea id="tabela_medidas" name="tabela_medidas" placeholder="Ex.: P = 38 / M = 40 / G = 42"><?php echo htmlspecialchars($produto['tabela_medidas']); ?></textarea>
                    </div>
                </div>

                <div class="admin-pro-panel">
                    <div class="admin-pro-panel-header">
                        <h2>Variações</h2>
                    </div>

                    <div class="admin-form-card">
                        <h3>Tamanhos disponíveis</h3>
                        <div class="admin-variacoes-grid">
                            <?php foreach ($tamanhos_padrao as $tamanho): ?>
                                <?php $checked = in_array($tamanho, $produto['tamanhos'] ?? [], true) ? 'checked' : ''; ?>
                                <label class="admin-check-card">
                                    <input type="checkbox" name="tamanhos[]" value="<?php echo htmlspecialchars($tamanho); ?>" <?php echo $checked; ?>>
                                    <span><?php echo htmlspecialchars($tamanho); ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="admin-form-card">
                        <h3>Cores disponíveis</h3>
                        <div class="admin-cores-grid">
                            <?php foreach ($cores_padrao as $cor): ?>
                                <?php
                                $valor_cor = $cor['nome'] . '|' . $cor['hex'];
                                $checked = in_array($valor_cor, $cores_selecionadas ?? [], true) ? 'checked' : '';
                                ?>
                                <label class="admin-cor-card">
                                    <input type="checkbox" name="cores[]" value="<?php echo htmlspecialchars($valor_cor); ?>" <?php echo $checked; ?>>
                                    <span class="cor-box" style="background: <?php echo htmlspecialchars($cor['hex']); ?>;"></span>
                                    <span class="cor-nome"><?php echo htmlspecialchars($cor['nome']); ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <div class="admin-pro-panel">
                    <div class="admin-pro-panel-header">
                        <h2>Promoção</h2>
                    </div>

                    <div class="form-group">
                        <label class="admin-inline-check">
                            <input type="checkbox" name="promocao_ativa" id="promocao_ativa" <?php echo !empty($produto['promocao_ativa']) ? 'checked' : ''; ?>>
                            <span>Ativar promoção neste produto</span>
                        </label>
                    </div>

                    <div class="form-group" id="grupo-preco-promocional">
                        <label for="preco_promocional">Preço promocional</label>
                        <input type="text" id="preco_promocional" name="preco_promocional" placeholder="Ex.: 149,90" value="<?php echo htmlspecialchars($produto['preco_promocional'] ?? ''); ?>">
                    </div>
                </div>
            </div>

            <div class="admin-product-right">
                <div class="admin-pro-panel admin-sticky-panel">
                    <div class="admin-pro-panel-header">
                        <h2>Imagens do produto</h2>
                    </div>

                    <div class="form-group">
                        <label for="imagem_principal">Imagem principal</label>
                        <input type="file" id="imagem_principal" name="imagem_principal" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                    </div>

                    <div class="form-group">
                        <label>Preview da capa</label>
                        <div class="admin-image-preview admin-image-preview-large">
                            <img id="preview-imagem" src="<?php echo htmlspecialchars($produto['imagem'] ?: '/assets/img/placeholder.jpg'); ?>" alt="Preview do produto">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="galeria">Galeria de imagens</label>
                        <input type="file" id="galeria" name="galeria[]" multiple accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                    </div>

                    <?php if (!empty($produto['galeria']) && is_array($produto['galeria'])): ?>
                        <div class="form-group">
                            <label>Galeria atual</label>
                            <div class="admin-gallery-grid">
                                <?php foreach ($produto['galeria'] as $img): ?>
                                    <div class="admin-gallery-item">
                                        <input type="hidden" name="galeria_atual[]" value="<?php echo htmlspecialchars($img); ?>">
                                        <img src="<?php echo htmlspecialchars($img); ?>" alt="Galeria">
                                        <label class="admin-gallery-remove">
                                            <input type="checkbox" name="remover_galeria[]" value="<?php echo htmlspecialchars($img); ?>">
                                            <span>Remover</span>
                                        </label>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="admin-product-actions">
                        <button type="submit" class="btn btn-gold">Salvar alterações</button>
                        <a href="/admin/produtos.php" class="admin-pro-top-btn" id="btn-cancelar-produto">Cancelar</a>
                    </div>
                </div>
            </div>
        </div>
    </form>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const imagemInput = document.getElementById('imagem_principal');
    const previewImagem = document.getElementById('preview-imagem');
    const promocaoCheckbox = document.getElementById('promocao_ativa');
    const grupoPrecoPromocional = document.getElementById('grupo-preco-promocional');
    const formProduto = document.getElementById('form-produto-admin');
    const cancelar = document.getElementById('btn-cancelar-produto');
    const nomeInput = document.getElementById('nome');
    const slugInput = document.getElementById('slug');

    function atualizarPromocao() {
        if (!promocaoCheckbox || !grupoPrecoPromocional) return;
        grupoPrecoPromocional.style.display = promocaoCheckbox.checked ? 'flex' : 'none';
    }

    atualizarPromocao();

    if (promocaoCheckbox) {
        promocaoCheckbox.addEventListener('change', atualizarPromocao);
    }

    if (imagemInput) {
        imagemInput.addEventListener('change', function () {
            const arquivo = this.files[0];
            if (!arquivo) return;

            const tiposPermitidos = ['image/jpeg', 'image/png', 'image/webp'];
            if (!tiposPermitidos.includes(arquivo.type)) {
                alert('Selecione apenas imagens JPG, JPEG, PNG ou WEBP.');
                this.value = '';
                return;
            }

            const leitor = new FileReader();
            leitor.onload = function (e) {
                previewImagem.src = e.target.result;
            };
            leitor.readAsDataURL(arquivo);
        });
    }

    function gerarSlug(texto) {
        return texto
            .toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .replace(/[^a-z0-9]+/g, '-')
            .replace(/^-+|-+$/g, '');
    }

    if (nomeInput && slugInput) {
        nomeInput.addEventListener('blur', function () {
            if (slugInput.value.trim() === '') {
                slugInput.value = gerarSlug(nomeInput.value);
            }
        });
    }

    if (formProduto) {
        formProduto.addEventListener('submit', function (e) {
            const confirmar = confirm('Deseja realmente salvar as alterações deste produto?');
            if (!confirmar) {
                e.preventDefault();
            }
        });
    }

    if (cancelar) {
        cancelar.addEventListener('click', function (e) {
            const confirmar = confirm('Deseja realmente cancelar? Alterações não salvas serão perdidas.');
            if (!confirmar) {
                e.preventDefault();
            }
        });
    }
});
</script>

<?php include __DIR__ . '/../includes/admin-layout-footer.php'; ?>