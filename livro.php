<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit;
}

require_once 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dados = json_decode(file_get_contents('php://input'), true);

    $usuario_id = intval($dados['usuario_id'] ?? 0);
    $titulo = trim($dados['titulo'] ?? '');
    $autor = trim($dados['autor'] ?? '');
    $tipo = $dados['tipo'] ?? '';

    if ($usuario_id <= 0 || $titulo === '' || $autor === '' || !in_array($tipo, ['lido', 'desejado'], true)) {
        http_response_code(400);
        echo json_encode(["erro" => "Preencha todos os dados do livro."]);
        exit;
    }

    $tabela = $tipo === 'lido' ? 'livros_lidos' : 'livros_desejados';

    $stmt = $conn->prepare("INSERT INTO $tabela (usuario_id, titulo, autor) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $usuario_id, $titulo, $autor);

    if ($stmt->execute()) {
        echo json_encode(["sucesso" => true, "mensagem" => "Livro adicionado!"]);
    } else {
        http_response_code(500);
        echo json_encode(["erro" => "Não foi possível adicionar o livro."]);
    }
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $usuario_id = intval($_GET['usuario_id'] ?? 0);

    if ($usuario_id <= 0) {
        http_response_code(400);
        echo json_encode(["erro" => "Usuário inválido."]);
        exit;
    }

    $lidos = [];
    $desejados = [];

    $stmt = $conn->prepare("SELECT id, titulo, autor FROM livros_lidos WHERE usuario_id = ? ORDER BY id DESC");
    $stmt->bind_param("i", $usuario_id);
    $stmt->execute();
    $resultado = $stmt->get_result();
    while ($row = $resultado->fetch_assoc()) $lidos[] = $row;

    $stmt = $conn->prepare("SELECT id, titulo, autor FROM livros_desejados WHERE usuario_id = ? ORDER BY id DESC");
    $stmt->bind_param("i", $usuario_id);
    $stmt->execute();
    $resultado = $stmt->get_result();
    while ($row = $resultado->fetch_assoc()) $desejados[] = $row;

    echo json_encode([
        "lidos" => $lidos,
        "desejados" => $desejados
    ]);
}
?>
