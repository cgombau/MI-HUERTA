<?php
    $error_msg    = $_GET['error'] ?? '';
    $nombre       = $_GET['nombre'] ?? '';
    $tipo         = $_GET['tipo'] ?? '';
    $dias_cosecha = $_GET['dias_cosecha'] ?? '';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mi Primera Huerta - Añadir Cultivo</title>
    <style>
        body { font-family: Arial, sans-serif; margin-left: 70px; }
        h1 { font-size: 40px; }
        a { font-size: 20px; }
        .error { color: red; font-weight: bold; }
        form { font-size: 24px;}
        label { display: inline-block; width: 260px; margin-bottom: 10px; }
        input[type="text"], input[type="number"], select { width: 300px; padding: 5px; font-size: 18px; }
        input[type="submit"] { font-size: 20px; padding: 10px 20px; margin-top: 20px; }
    </style>
</head>
<body>

    <h1>✏️ Añadir Nuevo Cultivo</h1>

    <p><a href="index.php">Volver al listado</a></p>

    <?php
        // Mensajes de error genéricos (Mejora 4)
        if ($error_msg === 'vacio') {
            echo '<p class="error"> ERROR: Todos los campos son obligatorios.</p>';
        }
        // Este bloque ahora también mostrará 'No se pudo guardar.' si el error viene de la BD
        elseif (! empty($error_msg) && $error_msg !== 'vacio') {
            echo '<p class="error"> ERROR: ' . htmlspecialchars($error_msg) . '</p>';
        }
    ?>

    <form action="./logic/procesar.php" method="POST">
        <label for="nombre">Nombre del Cultivo:</label>
        <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($nombre); ?>"><br>
        <label for="tipo">Tipo:</label>
        <select id="tipo" name="tipo">
            <option value="" disabled                                                                           <?php echo empty($tipo) ? 'selected' : ''; ?>>Selecciona un tipo</option>

            <?php
                $opciones_tipo = ["Hortaliza", "Fruto", "Cereal", "Legumbre", "Aromática", "Tubérculo"];

                foreach ($opciones_tipo as $opcion) {
                    $selected = ($opcion === $tipo) ? 'selected' : '';
                    echo "<option value=\"$opcion\" $selected>$opcion</option>";
                }
            ?>
        </select>
        <br>

        <label for="dias_cosecha">Días hasta la Cosecha:</label>
        <input type="number" id="dias_cosecha" name="dias_cosecha" min="1" value="<?php echo htmlspecialchars($dias_cosecha); ?>"><br><br>

        <input type="submit" value="Guardar Cultivo">
    </form>

</body>
</html>