<?php
$host = getenv('DB_HOST') ?: 'db';
$db   = getenv('DB_NAME') ?: 'livora';
$user = getenv('DB_USER') ?: 'livora';
$pass = getenv('DB_PASSWORD') ?: 'livora123';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    http_response_code(500);
    die(json_encode(["erro" => "Não foi possível conectar ao banco."]));
}

$conn->set_charset("utf8mb4");
?>
