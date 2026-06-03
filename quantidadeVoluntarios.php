<?php
require_once __DIR__ . '/php/conexao.php';

$sql = "SELECT COUNT(*) AS total FROM voluntarios";
$result = $conn->query($sql);

if ($result) {
    $row = $result->fetch_assoc();
    echo $row['total'];
} else {
    echo "0";
}