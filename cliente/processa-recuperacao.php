<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/email.php';

$arquivo_clientes = __DIR__ . '/../data/clientes.json';
$arquivo_tokens = __DIR__ . '/../data/reset_tokens.json';
$arquivo_log = __DIR__ . '/../data/reset_links.log';

$email = trim($_POST['email'] ?? '');

if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['auth_erro'] = 'Informe um e-mail válido.';
    header('Location: /cliente/auth.php?modo=forgot');
    exit;
}

$clientes = [];
if (file_exists($arquivo_clientes)) {
    $json = file_get_contents($arquivo_clientes);
    $clientes = json_decode($json, true);
    if (!is_array($clientes)) {
        $clientes = [];
    }
}

$cliente_encontrado = null;
foreach ($clientes as $cliente) {
    if (mb_strtolower(trim($cliente['email'] ?? '')) === mb_strtolower($email)) {
        $cliente_encontrado = $cliente;
        break;
    }
}

/* por segurança, mesmo se não encontrar, devolve mensagem genérica */
if (!$cliente_encontrado) {
    $_SESSION['auth_sucesso'] = 'Se o e-mail existir, o link de recuperação foi enviado.';
    header('Location: /cliente/auth.php?modo=forgot');
    exit;
}

$tokens = [];
if (file_exists($arquivo_tokens)) {
    $json = file_get_contents($arquivo_tokens);
    $tokens = json_decode($json, true);
    if (!is_array($tokens)) {
        $tokens = [];
    }
}

$token = bin2hex(random_bytes(32));
$expira_em = date('Y-m-d H:i:s', strtotime('+1 hour'));

$tokens[] = [
    'email' => $email,
    'token' => $token,
    'expira_em' => $expira_em,
    'usado' => false
];

file_put_contents(
    $arquivo_tokens,
    json_encode($tokens, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
);

$protocolo = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';

$link = $protocolo . '://' . $host . '/cliente/redefinir-senha.php?token=' . urlencode($token);

$assunto = 'Recuperação de senha - ' . $site_name;

$html = '
    <div style="font-family:Arial,sans-serif;max-width:600px;margin:0 auto;padding:20px;">
        <h2 style="color:#111;">Recuperação de senha</h2>
        <p>Olá, ' . htmlspecialchars($cliente_encontrado['nome'] ?? 'Cliente') . '.</p>
        <p>Recebemos uma solicitação para redefinir sua senha.</p>
        <p>Clique no botão abaixo para criar uma nova senha:</p>
        <p style="margin:30px 0;">
            <a href="' . htmlspecialchars($link) . '" style="background:#c7a441;color:#000;text-decoration:none;padding:14px 22px;border-radius:6px;font-weight:bold;display:inline-block;">
                Redefinir senha
            </a>
        </p>
        <p>Se você não solicitou isso, ignore este e-mail.</p>
        <p>Este link expira em 1 hora.</p>
    </div>
';

$enviado = enviarEmail(
    $email,
    $cliente_encontrado['nome'] ?? 'Cliente',
    $assunto,
    $html
);

/* salva log de apoio */
$linha_log = '[' . date('Y-m-d H:i:s') . '] ' . $email . ' => ' . $link . ' | enviado=' . ($enviado ? 'sim' : 'nao') . PHP_EOL;
file_put_contents($arquivo_log, $linha_log, FILE_APPEND);

if ($enviado) {
    $_SESSION['auth_sucesso'] = 'Enviamos o link de recuperação para seu e-mail.';
} else {
    $_SESSION['auth_erro'] = 'Não foi possível enviar o e-mail agora. Verifique as configurações SMTP.';
}

header('Location: /cliente/auth.php?modo=forgot');
exit;