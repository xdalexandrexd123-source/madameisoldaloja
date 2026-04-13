<?php
require_once __DIR__ . '/../includes/config.php';

if (!empty($_SESSION['admin_logado'])) {
    header('Location: /admin/dashboard.php');
    exit;
}

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario'] ?? '');
    $senha = trim($_POST['senha'] ?? '');

    $usuario_admin = 'admin';
    $senha_admin = '123456';

    if ($usuario === $usuario_admin && $senha === $senha_admin) {
        $_SESSION['admin_logado'] = true;
        $_SESSION['admin_usuario'] = 'Administrador';

        header('Location: /admin/dashboard.php');
        exit;
    } else {
        $erro = 'Usuário ou senha inválidos.';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | <?php echo htmlspecialchars($site_name); ?></title>
    <link rel="stylesheet" href="/assets/css/admin.css?v=2">
</head>
<body>
<section class="admin-login-pro-page">
    <div class="admin-login-pro-box">
        <div class="admin-login-pro-brand">
            <div class="admin-login-pro-logo">MI</div>
            <h1>Madame Isolda</h1>
            <p>Acesse o painel administrativo da loja</p>
        </div>

        <?php if ($erro): ?>
            <div class="alert-error"><?php echo htmlspecialchars($erro); ?></div>
        <?php endif; ?>

        <form method="post" class="admin-login-pro-form">
            <div class="form-group">
                <label for="usuario">Usuário</label>
                <input type="text" id="usuario" name="usuario" placeholder="Digite seu usuário" required>
            </div>

            <div class="form-group">
                <label for="senha">Senha</label>
                <input type="password" id="senha" name="senha" placeholder="Digite sua senha" required>
            </div>

            <button type="submit" class="btn btn-gold admin-login-pro-submit">Entrar no painel</button>
        </form>
    </div>
</section>
</body>
</html>