<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/phpmailer/src/PHPMailer.php';
require_once __DIR__ . '/phpmailer/src/SMTP.php';
require_once __DIR__ . '/phpmailer/src/Exception.php';

function enviarEmail($para, $nome, $assunto, $html)
{
    $mail = new \PHPMailer\PHPMailer\PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.hostinger.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'contato@madameisolda.shop';
        $mail->Password = 'MadameIsolda!1';
        $mail->SMTPSecure = \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        $mail->CharSet = 'UTF-8';

        $mail->setFrom('contato@madameisolda.shop', 'Madame Isolda');
        $mail->addAddress($para, $nome);

        $mail->isHTML(true);
        $mail->Subject = $assunto;
        $mail->Body = $html;
        $mail->AltBody = strip_tags($html);

        $mail->send();
        return true;

    } catch (\PHPMailer\PHPMailer\Exception $e) {
        echo 'Erro do PHPMailer: ' . $mail->ErrorInfo;
        return false;
    }
}