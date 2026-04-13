<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$site_name = "Madame Isolda Boutique";
$whatsapp_number = "5565999999999";
$instagram_url = "https://instagram.com/boutiquemadameisolda";
$site_email = "contato@madameisolda.com.br";
$site_location = "Lucas do Rio Verde - MT";

$admin_user = "admin";
$admin_password = "123456";

if (!isset($_SESSION['carrinho'])) {
    $_SESSION['carrinho'] = [];
}
?>