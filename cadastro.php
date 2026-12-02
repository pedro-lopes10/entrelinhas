<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit;
}

require_once 'conexao.php';

$dados = json_decode(file_get_contents('php://input'), true);

$nome = trim($dados['nome'] ?? '');
$email = trim($dados['email'] ?? '');

if ($nome === '' || $email === '') {
    http_response_code(400);
    echo json_encode(["erro" => "Nome e e-mail são obrigatórios."]);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(["erro" => "Digite um e-mail válido."]);
    exit;
}

$stmt = $conn->prepare("INSERT INTO usuarios (nome, email) VALUES (?, ?)");
$stmt->bind_param("ss", $nome, $email);

if ($stmt->execute()) {
    echo json_encode([
        "sucesso" => true,
        "id" => $stmt->insert_id,
        "mensagem" => "Perfil salvo com sucesso!"
    ]);
} else {
    if ($conn->errno === 1062) {
        http_response_code(409);
        echo json_encode(["erro" => "Este e-mail já está cadastrado."]);
    } else {
        http_response_code(500);
        echo json_encode(["erro" => "Erro ao salvar o perfil."]);
    }
}
?>
