<?php
require_once __DIR__ . '/../includes/config.php';

$page_title = 'Minha conta | ' . $site_name;

$modo = $_GET['modo'] ?? 'login';
$modos_validos = ['login', 'register', 'forgot'];
if (!in_array($modo, $modos_validos, true)) {
    $modo = 'login';
}

$mensagem_erro = $_SESSION['auth_erro'] ?? '';
$mensagem_sucesso = $_SESSION['auth_sucesso'] ?? '';
unset($_SESSION['auth_erro'], $_SESSION['auth_sucesso']);

include __DIR__ . '/../includes/header.php';
?>

<section class="auth-switch-page">
    <div class="container auth-switch-container">
        <div class="auth-switch-box">
            <div class="auth-switch-tabs">
                <a href="/cliente/auth.php?modo=login" class="auth-tab <?php echo $modo === 'login' ? 'active' : ''; ?>">Entrar</a>
                <a href="/cliente/auth.php?modo=register" class="auth-tab <?php echo $modo === 'register' ? 'active' : ''; ?>">Criar conta</a>
                <a href="/cliente/auth.php?modo=forgot" class="auth-tab <?php echo $modo === 'forgot' ? 'active' : ''; ?>">Recuperar senha</a>
            </div>

            <?php if ($mensagem_erro): ?>
                <div class="alert-error"><p><?php echo htmlspecialchars($mensagem_erro); ?></p></div>
            <?php endif; ?>

            <?php if ($mensagem_sucesso): ?>
                <div class="alert-success"><p><?php echo htmlspecialchars($mensagem_sucesso); ?></p></div>
            <?php endif; ?>

            <?php if ($modo === 'login'): ?>
                <div class="auth-switch-panel active">
                    <h1>Iniciar sessão</h1>
                    <p class="auth-switch-subtitle">Entre para acompanhar seus pedidos e finalizar compras mais rápido.</p>

                    <form action="/cliente/processa-login.php" method="post" class="auth-switch-form">
                        <input type="hidden" name="redirect" value="<?php echo htmlspecialchars($_SERVER['HTTP_REFERER'] ?? '/index.php'); ?>">

                        <div class="form-group">
                            <label for="login_email">E-mail</label>
                            <input type="email" id="login_email" name="email" required>
                        </div>

                        <div class="form-group password-field">
                            <label for="login_senha">Senha</label>
                            <input type="password" id="login_senha" name="senha" required>
                            <button type="button" class="toggle-password" data-target="login_senha">👁</button>
                        </div>

                        <div class="auth-switch-links">
                            <a href="/cliente/auth.php?modo=forgot">Esqueceu a senha?</a>
                        </div>

                        <button type="submit" class="btn auth-switch-submit">Iniciar sessão</button>

                        <p class="auth-switch-footer-text">
                            Não possui uma conta ainda?
                            <a href="/cliente/auth.php?modo=register">Criar uma conta</a>
                        </p>
                    </form>
                </div>
            <?php endif; ?>

            <?php if ($modo === 'register'): ?>
                <div class="auth-switch-panel active">
                    <h1>Criar uma conta</h1>
                    <p class="auth-switch-subtitle">Compre mais rápido e acompanhe seus pedidos em um só lugar.</p>

                    <form action="/cliente/processa-cadastro.php" method="post" class="auth-switch-form">
                        <div class="form-group">
                            <label for="cad_nome">Nome completo</label>
                            <input type="text" id="cad_nome" name="nome" placeholder="Ex.: Maria Perez" required>
                        </div>

                        <div class="form-group">
                            <label for="cad_email">E-mail</label>
                            <input type="email" id="cad_email" name="email" placeholder="Ex.: seuemail@email.com.br" required>
                        </div>

                        <div class="form-group">
                            <label for="cad_telefone">Telefone (opcional)</label>
                            <input type="text" id="cad_telefone" name="telefone" placeholder="Ex.: 65999999999">
                        </div>

                        <div class="form-group password-field">
                            <label for="cad_senha">Senha</label>
                            <input type="password" id="cad_senha" name="senha" required>
                            <button type="button" class="toggle-password" data-target="cad_senha">👁</button>
                        </div>

                        <div class="form-group password-field">
                            <label for="cad_confirmar_senha">Confirmar senha</label>
                            <input type="password" id="cad_confirmar_senha" name="confirmar_senha" required>
                            <button type="button" class="toggle-password" data-target="cad_confirmar_senha">👁</button>
                        </div>

                        <button type="submit" class="btn auth-switch-submit">Criar uma conta</button>

                        <p class="auth-switch-footer-text">
                            Já possui uma conta?
                            <a href="/cliente/auth.php?modo=login">Iniciar sessão</a>
                        </p>
                    </form>
                </div>
            <?php endif; ?>

            <?php if ($modo === 'forgot'): ?>
                <div class="auth-switch-panel active">
                    <h1>Recuperar senha</h1>
                    <p class="auth-switch-subtitle">Digite seu e-mail para receber o link de redefinição.</p>

                    <form action="/cliente/processa-recuperacao.php" method="post" class="auth-switch-form">
                        <div class="form-group">
                            <label for="forgot_email">E-mail</label>
                            <input type="email" id="forgot_email" name="email" required>
                        </div>

                        <button type="submit" class="btn auth-switch-submit">Enviar link de recuperação</button>

                        <p class="auth-switch-footer-text">
                            Lembrou sua senha?
                            <a href="/cliente/auth.php?modo=login">Voltar para entrar</a>
                        </p>
                    </form>
                </div>
            <?php endif; ?>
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