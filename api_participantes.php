<?php
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/php/conexao.php';

$participantes = [];

$sql = "SELECT nome, email, telefone, servico FROM participantes"; // Ajuste o nome da tabela se necessário
$result = $conn->query($sql);

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $participantes[] = $row;
    }
}

echo json_encode($participantes, JSON_UNESCAPED_UNICODE);
?>