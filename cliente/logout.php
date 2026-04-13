<?php
require_once __DIR__ . '/../includes/config.php';

unset($_SESSION['cliente_logado']);
unset($_SESSION['cliente_id']);
unset($_SESSION['cliente_nome']);
unset($_SESSION['cliente_email']);

header('Location: /index.php');
exit;