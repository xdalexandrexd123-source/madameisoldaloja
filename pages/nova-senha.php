<?php
require '../includes/conexao.php';

$token = $_GET['token'];

$stmt = $conn->prepare("SELECT * FROM usuarios WHERE reset_token=? AND reset_expira > NOW()");
$stmt->execute([$token]);
$user = $stmt->fetch();

if (!$user) die("Token inválido");

if ($_POST) {
    $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);

    $conn->prepare("UPDATE usuarios SET senha=?, reset_token=NULL WHERE id=?")
        ->execute([$senha,$user['id']]);

    echo "Senha atualizada!";
}
?>

<form method="POST">
    <input type="password" name="senha" placeholder="Nova senha">
    <button>Salvar</button>
</form>