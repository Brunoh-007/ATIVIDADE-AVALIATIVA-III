<?php
$host = "localhost";
$user = "root";
$password = ""; // No Laragon por padrão a senha é vazia
$database = "rede_social";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

// Define o charset para não ter problema com acentuação no HTML
$conn->set_charset("utf8mb4");