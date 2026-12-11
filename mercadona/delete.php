<?php

require 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit('Entra desde el listado de supermercados.');
}

if (!isset($_POST['id']) || !ctype_digit($_POST['id'])) {
    exit('ID de supermercado inválido.');
}

$id = $_POST['id'];

$consulta = $pdo->prepare('DELETE FROM mercadona WHERE id = ?');
$consulta->execute([$id]);

header('Location: index.php');
exit;
