<?php
header("Content-Type: application/json; charset=UTF-8");
require_once "conexao.php";

$sql = "SELECT id, nome, email, telefone, cidade, criado_em FROM clientes ORDER BY id DESC";
$resultado = $conn->query($sql);

$clientes = [];

while ($linha = $resultado->fetch_assoc()) {
    $clientes[] = $linha;
}

echo json_encode([
    "status" => "sucesso",
    "clientes" => $clientes
], JSON_UNESCAPED_UNICODE);

$conn->close();
?>
