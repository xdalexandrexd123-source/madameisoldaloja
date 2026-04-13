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
$sucesso = '';
$nome = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $senha = trim($_POST['senha'] ?? '');
    $confirmar_senha = trim($_POST['confirmar_senha'] ?? '');

    if ($nome === '') {
        $erro = 'Informe seu nome.';
    } elseif ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro = 'Informe um e-mail válido.';
    } elseif (strlen($senha) < 6) {
        $erro = 'A senha deve ter pelo menos 6 caracteres.';
    } elseif ($senha !== $confirmar_senha) {
        $erro = 'As senhas não coincidem.';
    } else {
        foreach ($clientes as $cliente) {
            if (strtolower($cliente['email']) === strtolower($email)) {
                $erro = 'Este e-mail já está cadastrado.';
                break;
            }
        }
    }

    if ($erro === '') {
        $novo_id = count($clientes) > 0 ? max(array_column($clientes, 'id')) + 1 : 1;

        $clientes[] = [
            'id' => $novo_id,
            'nome' => $nome,
            'email' => $email,
            'senha' => password_hash($senha, PASSWORD_DEFAULT)
        ];

        file_put_contents(
            $arquivo_clientes,
            json_encode($clientes, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );

        $sucesso = 'Conta criada com sucesso. Agora você já pode entrar.';
        $nome = '';
        $email = '';
    }
}

$page_title = "Criar conta | " . $site_name;
include __DIR__ . '/../includes/header.php';
?>

<section class="auth-page">
    <div class="container">
        <div class="auth-box">
            <h1>Criar conta</h1>

            <?php if ($erro): ?>
                <div class="alert-error"><p><?php echo htmlspecialchars($erro); ?></p></div>
            <?php endif; ?>

            <?php if ($sucesso): ?>
                <div class="alert-success"><p><?php echo htmlspecialchars($sucesso); ?></p></div>
            <?php endif; ?>

            <form action="/cliente/registrar.php" method="post" class="auth-form">
                <div class="form-group">
                    <label>Nome</label>
                    <input type="text" name="nome" value="<?php echo htmlspecialchars($nome); ?>" required>
                </div>

                <div class="form-group">
                    <label>E-mail</label>
                    <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>
                </div>

                <div class="form-group">
                    <label>Senha</label>
                    <input type="password" name="senha" required>
                </div>

                <div class="form-group">
                    <label>Confirmar senha</label>
                    <input type="password" name="confirmar_senha" required>
                </div>

                <button type="submit" class="btn btn-gold">Criar conta</button>
            </form>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>