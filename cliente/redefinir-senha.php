<?php
require_once __DIR__ . '/../includes/config.php';

$page_title = 'Redefinir senha | ' . $site_name;

$arquivo_tokens = __DIR__ . '/../data/reset_tokens.json';
$arquivo_clientes = __DIR__ . '/../data/clientes.json';

$token = trim($_GET['token'] ?? $_POST['token'] ?? '');
$erro = '';
$sucesso = '';

$tokens = [];
if (file_exists($arquivo_tokens)) {
    $json = file_get_contents($arquivo_tokens);
    $tokens = json_decode($json, true);
    if (!is_array($tokens)) {
        $tokens = [];
    }
}

$token_data = null;
$token_index = null;

foreach ($tokens as $index => $item) {
    if (($item['token'] ?? '') === $token) {
        $token_data = $item;
        $token_index = $index;
        break;
    }
}

$token_valido = false;
if (
    $token_data &&
    empty($token_data['usado']) &&
    !empty($token_data['expira_em']) &&
    strtotime($token_data['expira_em']) >= time()
) {
    $token_valido = true;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nova_senha = $_POST['nova_senha'] ?? '';
    $confirmar_senha = $_POST['confirmar_senha'] ?? '';

    if (!$token_valido) {
        $erro = 'Link inválido ou expirado.';
    } elseif (strlen($nova_senha) < 6) {
        $erro = 'A nova senha deve ter pelo menos 6 caracteres.';
    } elseif ($nova_senha !== $confirmar_senha) {
        $erro = 'As senhas não coincidem.';
    } else {
        $clientes = [];
        if (file_exists($arquivo_clientes)) {
            $json = file_get_contents($arquivo_clientes);
            $clientes = json_decode($json, true);
            if (!is_array($clientes)) {
                $clientes = [];
            }
        }

        foreach ($clientes as &$cliente) {
            if (mb_strtolower(trim($cliente['email'] ?? '')) === mb_strtolower($token_data['email'])) {
                $cliente['senha'] = password_hash($nova_senha, PASSWORD_DEFAULT);
                break;
            }
        }
        unset($cliente);

        $tokens[$token_index]['usado'] = true;

        file_put_contents(
            $arquivo_clientes,
            json_encode($clientes, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );

        file_put_contents(
            $arquivo_tokens,
            json_encode($tokens, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );

        $sucesso = 'Senha redefinida com sucesso. Agora você pode entrar.';
        $token_valido = false;
    }
}

include __DIR__ . '/../includes/header.php';
?>

<section class="auth-switch-page">
    <div class="container auth-switch-container">
        <div class="auth-switch-box">
            <div class="auth-switch-panel active">
                <h1>Redefinir senha</h1>
                <p class="auth-switch-subtitle">Digite sua nova senha abaixo.</p>

                <?php if ($erro): ?>
                    <div class="alert-error"><p><?php echo htmlspecialchars($erro); ?></p></div>
                <?php endif; ?>

                <?php if ($sucesso): ?>
                    <div class="alert-success">
                        <p><?php echo htmlspecialchars($sucesso); ?></p>
                        <p style="margin-top:10px;">
                            <a href="/cliente/auth.php?modo=login">Ir para login</a>
                        </p>
                    </div>
                <?php endif; ?>

                <?php if ($token_valido): ?>
                    <form action="/cliente/redefinir-senha.php" method="post" class="auth-switch-form">
                        <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">

                        <div class="form-group password-field">
                            <label for="nova_senha">Nova senha</label>
                            <input type="password" id="nova_senha" name="nova_senha" required>
                            <button type="button" class="toggle-password" data-target="nova_senha">👁</button>
                        </div>

                        <div class="form-group password-field">
                            <label for="confirmar_senha">Confirmar nova senha</label>
                            <input type="password" id="confirmar_senha" name="confirmar_senha" required>
                            <button type="button" class="toggle-password" data-target="confirmar_senha">👁</button>
                        </div>

                        <button type="submit" class="btn auth-switch-submit">Salvar nova senha</button>
                    </form>
                <?php elseif (!$sucesso): ?>
                    <div class="alert-error">
                        <p>Este link é inválido ou expirou.</p>
                        <p style="margin-top:10px;">
                            <a href="/cliente/auth.php?modo=forgot">Solicitar novo link</a>
                        </p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.toggle-password').forEach(function (button) {
        button.addEventListener('click', function () {
            const targetId = this.getAttribute('data-target');
            const input = document.getElementById(targetId);
            if (!input) return;

            if (input.type === 'password') {
                input.type = 'text';
                this.textContent = '🙈';
            } else {
                input.type = 'password';
                this.textContent = '👁';
            }
        });
    });
});
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>