<?php
ini_set("display_errors", value:1);
ini_set("display_startup_errors", value:1);
error_reporting(E_ALL);
// Nuevo: Usar config/conexion.php
$conn = require __DIR__ . '/config/conexion.php';
// Si tienes el archivo de funciones en logic/cultivos.php (Mejora 3), la ruta es simple:
require __DIR__ . '/logic/cultivos.php';

// Verificar conexión
if (!$conn) {
    error_log("Error: no se pudo conectar a la base de datos.");
}

$sql  = "SELECT id, nombre, tipo, dias_cosecha FROM cultivos ORDER BY id ASC";
$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    error_log("Error en la consulta: " . mysqli_error($conn));
}

mysqli_stmt_execute($stmt);

$resultado = mysqli_stmt_get_result($stmt);

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mi Primera Huerta - Listado</title>
    <style>
       body { font-family: Arial, sans-serif; margin-left: 70px; }
        h1 { font-size: 40px; }
        a { font-size: 20px; }
        table { width: 80%; font-size: 24px; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #99c23b; text-align: center; }
    </style>
</head>
<body>

    <h1>🌱 Listado de Cultivos</h1>

    <p><a href="nuevo.php">Añadir Nuevo Cultivo</a></p>

    <?php if (mysqli_num_rows($resultado) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Tipo</th>
                    <th>Días cosecha</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    while ($fila = mysqli_fetch_assoc($resultado)):
                ?>
                    <tr>
                        <td><?php echo htmlspecialchars($fila['id']); ?></td>
                        <td><?php echo htmlspecialchars($fila['nombre']); ?></td>
                        <td><?php echo htmlspecialchars($fila['tipo']); ?></td>
                        <td><?php echo htmlspecialchars($fila['dias_cosecha']); ?></td>
                        <td>
                            <?php
                                echo calcularCosecha($fila['dias_cosecha']);
                            ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Aún no hay cultivos registrados.</p>
    <?php endif; ?>

    <?php
        mysqli_close($conn);
    ?>

</body>
</html>