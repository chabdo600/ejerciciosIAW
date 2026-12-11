<?php

require 'conexion.php';

$supermercados = $pdo->query(
    'SELECT id, direccion, localidad, fecha_apertura, encargado, telefono, ingreso_anual
     FROM mercadona ORDER BY localidad, direccion, id'
)->fetchAll();
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Supermercados Mercadona</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
    <header>
        <h1>Supermercados Mercadona</h1>
        <a class="boton" href="create.php">Añadir supermercado</a>
    </header>
    <?php if (!$supermercados): ?>
        <p>El listado aún está vacío.</p>
    <?php else: ?>
        <div class="tabla">
            <table>
                <thead><tr>
                    <th>ID</th><th>Dirección</th><th>Localidad</th><th>Fecha de apertura</th><th>Encargado</th><th>Teléfono</th><th>Ingreso anual</th><th>Acciones</th>
                </tr></thead>
                <tbody>
                <?php foreach ($supermercados as $supermercado): ?>
                    <tr>
                        <td><?= (int) $supermercado['id'] ?></td>
                        <td><?= htmlspecialchars((string) $supermercado['direccion']) ?></td>
                        <td><?= htmlspecialchars((string) $supermercado['localidad']) ?></td>
                        <td><?= htmlspecialchars((string) $supermercado['fecha_apertura']) ?></td>
                        <td><?= htmlspecialchars((string) $supermercado['encargado']) ?></td>
                        <td><?= htmlspecialchars((string) $supermercado['telefono']) ?></td>
                        <td><?= htmlspecialchars((string) $supermercado['ingreso_anual']) ?></td>
                        <td class="acciones">
                            <a href="edit.php?id=<?= (int) $supermercado['id'] ?>">Editar</a>
                            <form method="post" action="delete.php">
                                <input type="hidden" name="id" value="<?= (int) $supermercado['id'] ?>">
                                <button class="eliminar" type="submit">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</main>
</body>
</html>
