<?php

require 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit('Entra desde el listado de supermercados.');
}

if (!isset($_POST['direccion'], $_POST['localidad'], $_POST['fecha_apertura'],
    $_POST['encargado'], $_POST['telefono'], $_POST['ingreso_anual'])) {
    exit('Faltan datos del formulario.');
}

$direccion = trim($_POST['direccion']);
$localidad = trim($_POST['localidad']);
$fecha_apertura = trim($_POST['fecha_apertura']);
$encargado = trim($_POST['encargado']);
$telefono = trim($_POST['telefono']);
$ingreso_anual = trim($_POST['ingreso_anual']);

if ($direccion === '' || $localidad === '' || $fecha_apertura === '' || $encargado === '') {
    exit('Rellena la dirección, la localidad, la fecha de apertura y el encargado.');
}

if ($telefono === '') {
    $telefono = null;
}

if ($ingreso_anual === '') {
    $ingreso_anual = '0';
}

$consulta = $pdo->prepare(
    'INSERT INTO mercadona (direccion, localidad, fecha_apertura, encargado, telefono, ingreso_anual) VALUES (?, ?, ?, ?, ?, ?)'
);
try {
    $consulta->execute([$direccion, $localidad, $fecha_apertura, $encargado, $telefono, $ingreso_anual]);
} catch (PDOException $error) {
    exit('No se pudo guardar. Revisa los datos y los posibles duplicados.');
}

header('Location: index.php');
exit;
