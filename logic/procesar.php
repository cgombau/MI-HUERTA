<?php

ini_set("display_errors", 1);
ini_set("display_startup_errors", 1);
error_reporting(E_ALL);

// conexión
$conn = require __DIR__ . '/../config/conexion.php';

// funciones
require __DIR__ . '/cultivos.php';

if (!$conn) {
    error_log("Error: No se pudo conectar a la base de datos.");
    header("Location: ../nuevo.php?error=conexion");
    exit;
}

// Sanitización correcta
$nombre       = filter_input(INPUT_POST, 'nombre', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
$tipo         = filter_input(INPUT_POST, 'tipo', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
$dias_cosecha = filter_input(INPUT_POST, 'dias_cosecha', FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);

// Validación
if (empty($nombre) || empty($tipo) || $dias_cosecha === false) {

    $nombre_url = urlencode($_POST['nombre'] ?? '');
    $tipo_url   = urlencode($_POST['tipo'] ?? '');
    $dias_url   = urlencode($_POST['dias_cosecha'] ?? '');

    header("Location: ../nuevo.php?error=vacio&nombre=$nombre_url&tipo=$tipo_url&dias_cosecha=$dias_url");
    exit;
}

// Preparar INSERT con conexión correcta
$stmt = mysqli_prepare($conn, "INSERT INTO cultivos (nombre, tipo, dias_cosecha) VALUES (?, ?, ?)");

if (!$stmt) {
    error_log("Fallo preparar INSERT: " . mysqli_error($conn));
    header("Location: ../nuevo.php?error=db");
    exit;
}

mysqli_stmt_bind_param($stmt, "ssi", $nombre, $tipo, $dias_cosecha);

if (mysqli_stmt_execute($stmt)) {
    header("Location: ../index.php?ok=1");
    exit;
} else {
    error_log("Fallo ejecutar INSERT: " . mysqli_stmt_error($stmt));
    header("Location: ../nuevo.php?error=insert");
    exit;
}

mysqli_stmt_close($stmt);
mysqli_close($conn);

