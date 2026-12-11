<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Añadir supermercado</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="formulario">
    <a href="index.php">Volver al listado</a>
    <h1>Añadir supermercado</h1>
    <form method="post" action="store.php">
        <label>Dirección
            <input name="direccion" maxlength="150" required>
        </label>
        <label>Localidad
            <input name="localidad" maxlength="100" required>
        </label>
        <label>Fecha de apertura
            <input name="fecha_apertura" type="date" required>
        </label>
        <label>Encargado
            <input name="encargado" maxlength="150" required>
        </label>
        <label>Teléfono
            <input name="telefono" type="tel" maxlength="12">
        </label>
        <label>Ingreso anual
            <input name="ingreso_anual" type="number" step="0.001" min="-9999999.999" max="9999999.999" value="0">
        </label>
        <button type="submit">Guardar supermercado</button>
    </form>
</main>
</body>
</html>
