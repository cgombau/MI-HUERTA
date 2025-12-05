<?php
// Define los parámetros de conexión a la base de datos MySQL
$servidor = "localhost"; // La dirección del servidor de la base de datos.
$usuario = "root";       // El nombre de usuario para acceder a la base de datos.
$password = "";          // La contraseña del usuario (vacía en este caso).
$base_datos = "huerta_db"; // El nombre de la base de datos a utilizar.

    /*
    $server     = getenv('DB_SERVER');
    $usuario    = getenv('DB_USER');
    $password   = getenv('DB_PASS');
    $base_datos = getenv('DB_NAME');
    */

    $conn = mysqli_connect($servidor, $usuario, $password, $base_datos);

    if (!$conn) {
        error_log("Error de conexión a la base de datos: " . mysqli_connect_error());
    } else {
        return $conn;
    }
?>

