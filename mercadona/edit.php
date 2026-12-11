<?php

require 'conexion.php';

if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
    exit('ID de supermercado inválido.');
}

$id = $_GET['id'];

$consulta = $pdo->prepare('SELECT * FROM mercadona WHERE id = ?');
$consulta->execute([$id]);
$supermercado = $consulta->fetch();

if (!$supermercado) {
    exit('Supermercado no encontrado.');
}

?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Editar supermercado</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="formulario">
    <a href="index.php">Volver al listado</a>
    <h1>Editar supermercado</h1>
    <form method="post" action="update.php">
        <input type="hidden" name="id" value="<?= (int) $supermercado['id'] ?>">
        <label>Dirección
            <input name="direccion" maxlength="150" required
                   value="<?= htmlspecialchars($supermercado['direccion']) ?>">
        </label>
        <label>Localidad
            <input name="localidad" maxlength="100" required
                   value="<?= htmlspecialchars($supermercado['localidad']) ?>">
        </label>
        <label>Fecha de apertura
            <input name="fecha_apertura" type="date" required
                   value="<?= htmlspecialchars($supermercado['fecha_apertura']) ?>">
        </label>
        <label>Encargado
            <input name="encargado" maxlength="150" required
                   value="<?= htmlspecialchars($supermercado['encargado']) ?>">
        </label>
        <label>Teléfono
            <input name="telefono" type="tel" maxlength="12"
                   value="<?= htmlspecialchars((string) $supermercado['telefono']) ?>">
        </label>
        <label>Ingreso anual
            <input name="ingreso_anual" type="number" step="0.001" min="-9999999.999" max="9999999.999"
                   value="<?= htmlspecialchars((string) $supermercado['ingreso_anual']) ?>">
        </label>
        <button type="submit">Guardar supermercado</button>
    </form>
</main>
</body>
</html>
