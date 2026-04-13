<?php
require_once __DIR__ . '/../includes/config.php';

unset($_SESSION['admin_logado']);
unset($_SESSION['admin_usuario']);

header('Location: /admin/login.php');
exit;