<?php
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/php/conexao.php';

$voluntarios = [];

$sql = "SELECT
            id,
            foto,
            nome,
            identidade,
            cpf,
            email,
            telefone,
            data_nascimento,
            especialidade,
            conselho,
            criado_em,
            tipo_conselho,
            numero_conselho,
            documento_conselho,
            status
        FROM voluntarios";

$result = $conn->query($sql);

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $voluntarios[] = $row;
    }
}

echo json_encode($voluntarios, JSON_UNESCAPED_UNICODE);