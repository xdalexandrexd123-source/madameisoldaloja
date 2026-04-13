<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require __DIR__ . '/includes/email.php';

$ok = enviarEmail(
    'xdalexandrexd123@gmail.com',
    'Alexandre',
    'Teste de envio Madame Isolda',
    '<h1>Funcionando!</h1><p>Seu sistema de email está ok.</p>'
);

if ($ok) {
    echo 'Email enviado com sucesso!';
} else {
    echo 'Erro ao enviar email.';
}