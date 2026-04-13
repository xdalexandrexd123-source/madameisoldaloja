<?php
require '../includes/conexao.php';
require '../includes/email.php';

$msg = "";

/* LOGIN */
if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    $stmt = $conn->prepare("SELECT * FROM usuarios WHERE email=?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($senha, $user['senha'])) {
        session_start();
        $_SESSION['user'] = $user['id'];
        header("Location: ../index.php");
        exit;
    } else {
        $msg = "Email ou senha inválidos";
    }
}

/* CADASTRO */
if (isset($_POST['register'])) {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO usuarios (nome,email,senha) VALUES (?,?,?)");
    $stmt->execute([$nome,$email,$senha]);

    $msg = "Conta criada com sucesso!";
}

/* RECUPERAR SENHA */
if (isset($_POST['recuperar'])) {
    $email = $_POST['email'];

    $stmt = $conn->prepare("SELECT * FROM usuarios WHERE email=?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user) {
        $token = bin2hex(random_bytes(32));
        $expira = date('Y-m-d H:i:s', strtotime('+1 hour'));

        $conn->prepare("UPDATE usuarios SET reset_token=?, reset_expira=? WHERE email=?")
            ->execute([$token,$expira,$email]);

        $link = "https://orangered-ibis-693668.hostingersite.com/pages/nova-senha.php?token=$token";

        enviarEmail($email, $user['nome'], "Recuperar senha",
            "<a href='$link'>Clique para redefinir sua senha</a>"
        );

        $msg = "Email enviado!";
    }
}
?>

<h2>Login / Cadastro / Recuperar</h2>

<p><?= $msg ?></p>

<hr>

<!-- LOGIN -->
<form method="POST">
    <h3>Entrar</h3>
    <input name="email" placeholder="Email">
    <input name="senha" type="password" placeholder="Senha">
    <button name="login">Entrar</button>
</form>

<hr>

<!-- CADASTRO -->
<form method="POST">
    <h3>Criar conta</h3>
    <input name="nome" placeholder="Nome">
    <input name="email" placeholder="Email">
    <input name="senha" type="password" placeholder="Senha">
    <button name="register">Cadastrar</button>
</form>

<hr>

<!-- RECUPERAR -->
<form method="POST">
    <h3>Recuperar senha</h3>
    <input name="email" placeholder="Email">
    <button name="recuperar">Recuperar</button>
</form>