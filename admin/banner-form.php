<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/admin-auth.php';

$arquivo_banners = __DIR__ . '/../data/banners.json';
$pasta_upload = __DIR__ . '/../assets/img/banners';

if (!is_dir($pasta_upload)) {
    mkdir($pasta_upload, 0775, true);
}

$banners = [];
if (file_exists($arquivo_banners)) {
    $json = file_get_contents($arquivo_banners);
    $banners = json_decode($json, true);
    if (!is_array($banners)) {
        $banners = [];
    }
}

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$editando = false;

$banner = [
    'id' => '',
    'titulo' => '',
    'subtitulo' => '',
    'imagem' => '/assets/img/placeholder.jpg',
    'botao_texto' => '',
    'botao_link' => '',
    'ordem' => count($banners) + 1,
    'ativo' => true
];

if ($id > 0) {
    foreach ($banners as $item) {
        if ((int)($item['id'] ?? 0) === $id) {
            $banner = array_merge($banner, $item);
            $editando = true;
            break;
        }
    }
}

$erro = '';
$sucesso = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_post = isset($_POST['id']) ? (int) $_POST['id'] : 0;
    $titulo = trim($_POST['titulo'] ?? '');
    $subtitulo = trim($_POST['subtitulo'] ?? '');
    $imagem_atual = trim($_POST['imagem_atual'] ?? '/assets/img/placeholder.jpg');
    $botao_texto = trim($_POST['botao_texto'] ?? '');
    $botao_link = trim($_POST['botao_link'] ?? '');
    $ordem = isset($_POST['ordem']) ? (int) $_POST['ordem'] : 1;
    $ativo = isset($_POST['ativo']);

    if ($titulo === '') {
        $erro = 'Informe o título do banner.';
    } elseif ($botao_texto === '') {
        $erro = 'Informe o texto do botão.';
    } elseif ($botao_link === '') {
        $erro = 'Informe o link do botão.';
    } elseif ($ordem < 1) {
        $erro = 'Informe uma ordem válida.';
    }

    $imagem_final = $imagem_atual !== '' ? $imagem_atual : '/assets/img/placeholder.jpg';

    if (
        $erro === '' &&
        isset($_FILES['imagem']) &&
        $_FILES['imagem']['error'] !== UPLOAD_ERR_NO_FILE
    ) {
        if ($_FILES['imagem']['error'] !== UPLOAD_ERR_OK) {
            $erro = 'Erro ao enviar a imagem do banner.';
        } else {
            $nome_original = $_FILES['imagem']['name'];
            $tmp = $_FILES['imagem']['tmp_name'];
            $extensao = strtolower(pathinfo($nome_original, PATHINFO_EXTENSION));

            if (!in_array($extensao, ['jpg', 'jpeg', 'png', 'webp'], true)) {
                $erro = 'Envie somente JPG, JPEG, PNG ou WEBP.';
            } else {
                $finfo = finfo_open(FILEINFO_MIME_TYPE);
                $mime = finfo_file($finfo, $tmp);
                finfo_close($finfo);

                if (!in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true)) {
                    $erro = 'Arquivo inválido. Envie JPG, JPEG, PNG ou WEBP.';
                } else {
                    $nome_arquivo = 'banner_' . time() . '_' . mt_rand(1000, 9999) . '.' . $extensao;
                    $destino = $pasta_upload . '/' . $nome_arquivo;

                    if (move_uploaded_file($tmp, $destino)) {
                        $imagem_final = '/assets/img/banners/' . $nome_arquivo;
                    } else {
                        $erro = 'Não foi possível salvar a imagem do banner.';
                    }
                }
            }
        }
    }

    if ($erro === '') {
        $novo_id = $id_post > 0
            ? $id_post
            : ((count($banners) > 0 ? max(array_column($banners, 'id')) : 0) + 1);

        $novo_banner = [
            'id' => $novo_id,
            'titulo' => $titulo,
            'subtitulo' => $subtitulo,
            'imagem' => $imagem_final,
            'botao_texto' => $botao_texto,
            'botao_link' => $botao_link,
            'ordem' => $ordem,
            'ativo' => $ativo
        ];

        if ($id_post > 0) {
            foreach ($banners as $index => $item) {
                if ((int)($item['id'] ?? 0) === $id_post) {
                    $banners[$index] = $novo_banner;
                    break;
                }
            }
            $sucesso = 'Banner atualizado com sucesso.';
        } else {
            $banners[] = $novo_banner;
            $sucesso = 'Banner criado com sucesso.';
        }

        usort($banners, function ($a, $b) {
            return ((int)($a['ordem'] ?? 0)) <=> ((int)($b['ordem'] ?? 0));
        });

        file_put_contents(
            $arquivo_banners,
            json_encode(array_values($banners), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );

        $banner = $novo_banner;
        $editando = true;
    } else {
        $banner = [
            'id' => $id_post,
            'titulo' => $titulo,
            'subtitulo' => $subtitulo,
            'imagem' => $imagem_final,
            'botao_texto' => $botao_texto,
            'botao_link' => $botao_link,
            'ordem' => $ordem,
            'ativo' => $ativo
        ];
    }
}

$admin_page_title = $editando ? 'Editar banner' : 'Novo banner';
include __DIR__ . '/../includes/admin-layout-header.php';
?>

<section class="admin-pro-content-section">
    <div class="admin-pro-panel">
        <div class="admin-pro-topbar-actions" style="justify-content:flex-end; margin-bottom:18px;">
            <a href="/admin/banners.php" class="admin-pro-top-btn" id="btn-cancelar-banner-topo">Voltar</a>
        </div>

        <div class="admin-pro-panel-header">
            <h2><?php echo $editando ? 'Atualize os dados do banner' : 'Cadastre um novo banner'; ?></h2>
        </div>

        <?php if ($erro): ?>
            <div class="alert-error"><?php echo htmlspecialchars($erro); ?></div>
        <?php endif; ?>

        <?php if ($sucesso): ?>
            <div class="alert-success"><?php echo htmlspecialchars($sucesso); ?></div>
        <?php endif; ?>

        <form action="" method="post" enctype="multipart/form-data" class="admin-login-pro-form" id="form-banner-admin">
            <input type="hidden" name="id" value="<?php echo htmlspecialchars((string)$banner['id']); ?>">
            <input type="hidden" name="imagem_atual" value="<?php echo htmlspecialchars($banner['imagem']); ?>">

            <div class="form-group">
                <label for="titulo">Título do banner</label>
                <input type="text" id="titulo" name="titulo" value="<?php echo htmlspecialchars($banner['titulo']); ?>" required>
            </div>

            <div class="form-group">
                <label for="subtitulo">Subtítulo</label>
                <textarea id="subtitulo" name="subtitulo" placeholder="Texto complementar do banner"><?php echo htmlspecialchars($banner['subtitulo']); ?></textarea>
            </div>

            <div class="form-group">
                <label for="botao_texto">Texto do botão</label>
                <input type="text" id="botao_texto" name="botao_texto" value="<?php echo htmlspecialchars($banner['botao_texto']); ?>" required>
            </div>

            <div class="form-group">
                <label for="botao_link">Link do botão</label>
                <input type="text" id="botao_link" name="botao_link" placeholder="/catalogo.php" value="<?php echo htmlspecialchars($banner['botao_link']); ?>" required>
            </div>

            <div class="form-group">
                <label for="ordem">Ordem de exibição</label>
                <input type="number" id="ordem" name="ordem" min="1" value="<?php echo (int)($banner['ordem'] ?? 1); ?>" required>
            </div>

            <div class="form-group">
                <label class="admin-inline-check">
                    <input type="checkbox" name="ativo" <?php echo !empty($banner['ativo']) ? 'checked' : ''; ?>>
                    <span>Banner ativo</span>
                </label>
            </div>

            <div class="form-group">
                <label for="imagem">Imagem do banner (JPG, JPEG, PNG ou WEBP)</label>
                <input type="file" id="imagem" name="imagem" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
            </div>

            <div class="form-group">
                <label>Preview da imagem</label>
                <div class="admin-image-preview banner-preview">
                    <img id="preview-imagem-banner" src="<?php echo htmlspecialchars($banner['imagem'] ?: '/assets/img/placeholder.jpg'); ?>" alt="Preview do banner">
                </div>
            </div>

            <div class="admin-pro-topbar-actions">
                <button type="submit" class="btn btn-gold">Salvar banner</button>
                <a href="/admin/banners.php" class="admin-pro-top-btn" id="btn-cancelar-banner">Cancelar</a>
            </div>
        </form>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const imagemInput = document.getElementById('imagem');
    const previewImagem = document.getElementById('preview-imagem-banner');
    const formBanner = document.getElementById('form-banner-admin');
    const cancelarTopo = document.getElementById('btn-cancelar-banner-topo');
    const cancelar = document.getElementById('btn-cancelar-banner');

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

    if (formBanner) {
        formBanner.addEventListener('submit', function (e) {
            const confirmar = confirm('Deseja realmente salvar este banner?');
            if (!confirmar) {
                e.preventDefault();
            }
        });
    }

    function confirmarCancelamento(e) {
        const confirmar = confirm('Deseja realmente cancelar? Alterações não salvas serão perdidas.');
        if (!confirmar) {
            e.preventDefault();
        }
    }

    if (cancelarTopo) cancelarTopo.addEventListener('click', confirmarCancelamento);
    if (cancelar) cancelar.addEventListener('click', confirmarCancelamento);
});
</script>

<?php include __DIR__ . '/../includes/admin-layout-footer.php'; ?>