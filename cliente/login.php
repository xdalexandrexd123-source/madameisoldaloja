<?php
require_once __DIR__ . '/../includes/config.php';

if (!empty($_SESSION['cliente_logado'])) {
    header('Location: /cliente/conta.php');
    exit;
}

$arquivo_clientes = __DIR__ . '/../data/clientes.json';
$clientes = [];

if (file_exists($arquivo_clientes)) {
    $json = file_get_contents($arquivo_clientes);
    $clientes = json_decode($json, true);
    if (!is_array($clientes)) {
        $clientes = [];
    }
}

$erro = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $senha = trim($_POST['senha'] ?? '');

    if ($email === '' || $senha === '') {
        $erro = 'Preencha e-mail e senha.';
    } else {
        foreach ($clientes as $cliente) {
            if (strtolower($cliente['email']) === strtolower($email) && password_verify($senha, $cliente['senha'])) {
                $_SESSION['cliente_logado'] = true;
                $_SESSION['cliente_id'] = $cliente['id'];
                $_SESSION['cliente_nome'] = $cliente['nome'];
                $_SESSION['cliente_email'] = $cliente['email'];

                header('Location: /cliente/conta.php');
                exit;
            }
        }

        $erro = 'E-mail ou senha inválidos.';
    }
}

$page_title = "Entrar | " . $site_name;
include __DIR__ . '/../includes/header.php';
?>

<section class="auth-page">
    <div class="container">
        <div class="auth-box">
            <h1>Entrar</h1>

            <?php if ($erro): ?>
                <div class="alert-error"><p><?php echo htmlspecialchars($erro); ?></p></div>
            <?php endif; ?>

            <form action="/cliente/login.php" method="post" class="auth-form">
                <div class="form-group">
                    <label>E-mail</label>
                    <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>
                </div>

                <div class="form-group">
                    <label>Senha</label>
                    <input type="password" name="senha" required>
                </div>

                <button type="submit" class="btn btn-gold">Entrar</button>
            </form>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>