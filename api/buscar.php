<?php
header("Content-Type: application/json; charset=UTF-8");
require_once "conexao.php";

if (!isset($_GET["id"])) {
    http_response_code(400);
    echo json_encode([
        "status" => "erro",
        "mensagem" => "Informe o ID do cliente."
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

$id = intval($_GET["id"]);

$stmt = $conn->prepare("SELECT id, nome, email, telefone, cidade, criado_em FROM clientes WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$resultado = $stmt->get_result();

if ($resultado->num_rows === 0) {
    http_response_code(404);
    echo json_encode([
        "status" => "erro",
        "mensagem" => "Cliente não encontrado."
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

echo json_encode([
    "status" => "sucesso",
    "cliente" => $resultado->fetch_assoc()
], JSON_UNESCAPED_UNICODE);

$stmt->close();
$conn->close();
?>
