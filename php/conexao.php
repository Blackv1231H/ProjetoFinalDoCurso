<?php

$host = "mysql-agendsaude.alwaysdata.net";
$user = "agendsaude";
$pass = "Godzillaekong02@";
$db = "agendsaude_db";

$conn = new mysqli(
    $host,
    $user,
    $pass,
    $db
);

if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}
?>