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

$stmt = $conn->prepare("UPDATE clientes SET nome = ?, email = ?, telefone = ?, cidade = ? WHERE id = ?");
$stmt->bind_param("ssssi", $nome, $email, $telefone, $cidade, $id);
$stmt->execute();

if ($stmt->affected_rows > 0) {
    echo json_encode([
        "status" => "sucesso",
        "mensagem" => "Cliente atualizado com sucesso."
    ], JSON_UNESCAPED_UNICODE);
} else {
    http_response_code(404);
    echo json_encode([
        "status" => "erro",
        "mensagem" => "Cliente não encontrado ou nenhum dado foi alterado."
    ], JSON_UNESCAPED_UNICODE);
}

$stmt->close();
$conn->close();
?>
