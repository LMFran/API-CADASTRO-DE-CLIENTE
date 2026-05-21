<?php
header("Content-Type: application/json; charset=UTF-8");
require_once "conexao.php";

$dados = json_decode(file_get_contents("php://input"), true);

if (
    empty($dados["nome"]) ||
    empty($dados["email"]) ||
    empty($dados["telefone"]) ||
    empty($dados["cidade"])
) {
    http_response_code(400);
    echo json_encode([
        "status" => "erro",
        "mensagem" => "Preencha todos os campos: nome, email, telefone e cidade."
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

$nome = $dados["nome"];
$email = $dados["email"];
$telefone = $dados["telefone"];
$cidade = $dados["cidade"];

$stmt = $conn->prepare("INSERT INTO clientes (nome, email, telefone, cidade) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $nome, $email, $telefone, $cidade);

if ($stmt->execute()) {
    http_response_code(201);
    echo json_encode([
        "status" => "sucesso",
        "mensagem" => "Cliente cadastrado com sucesso.",
        "id" => $stmt->insert_id
    ], JSON_UNESCAPED_UNICODE);
} else {
    http_response_code(500);
    echo json_encode([
        "status" => "erro",
        "mensagem" => "Erro ao cadastrar cliente."
    ], JSON_UNESCAPED_UNICODE);
}

$stmt->close();
$conn->close();
?>
