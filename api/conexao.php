<?php
$host = "localhost";
$usuario = "root";
$senha = "";
$banco = "projeto_clientes";

$conn = new mysqli($host, $usuario, $senha, $banco);

if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode([
        "status" => "erro",
        "mensagem" => "Erro ao conectar com o banco de dados."
    ]);
    exit;
}

$conn->set_charset("utf8mb4");
?>
