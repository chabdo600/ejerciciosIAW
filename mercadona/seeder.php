<?php

if (PHP_SAPI !== 'cli') {
    exit('Ejecuta este archivo desde la terminal.');
}

require 'conexion.php';

$supermercados = [
    ['Calle Mayor, 12', 'Madrid', '2018-05-12', 'Ana Martín', null, '0.000'],
    ['Avenida del Parque, 8', 'Valencia', '2020-09-10', 'Luis García', null, '0.000'],
    ['Calle del Mercado, 24', 'Sevilla', '2022-03-15', 'Eva Torres', null, '0.000'],
];

$buscar = $pdo->prepare(
    'SELECT COUNT(*) FROM mercadona WHERE (direccion = ? AND localidad = ?) OR encargado = ?'
);
$insertar = $pdo->prepare(
    'INSERT INTO mercadona (direccion, localidad, fecha_apertura, encargado, telefono, ingreso_anual)
     VALUES (?, ?, ?, ?, ?, ?)'
);

foreach ($supermercados as $datos) {
    $buscar->execute([$datos[0], $datos[1], $datos[3]]);
    if ($buscar->fetchColumn() == 0) {
        $insertar->execute($datos);
    }
}

echo "Supermercados de ejemplo preparados.\n";
