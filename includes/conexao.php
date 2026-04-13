<?php

$host = "localhost";
$db   = "u700779657_LojaMadameIsol";
$user = "u700779657_Madameissonda";
$pass = "MadameIsolda!1";

try {
    $conn = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erro no banco: " . $e->getMessage());
}