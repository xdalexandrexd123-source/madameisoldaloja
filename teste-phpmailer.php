<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/includes/phpmailer/src/PHPMailer.php';
require_once __DIR__ . '/includes/phpmailer/src/SMTP.php';
require_once __DIR__ . '/includes/phpmailer/src/Exception.php';

echo 'PHPMailer carregado com sucesso!';