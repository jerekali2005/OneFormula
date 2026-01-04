<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

if (isset($_POST['username'], $_POST['pass1'], $_POST['pass2'])) {
    require "conexion.php"; // Verifica que el nombre del archivo de conexión sea correcto

    // Escapar y obtener los valores de los campos del formulario
    $username = $mysqli->real_escape_string($_POST['username']);
    $pass1 = $mysqli->real_escape_string($_POST['pass1']);
    $pass2 = $mysqli->real_escape_string($_POST['pass2']);

    // Verificar que las contraseñas coincidan
    if ($pass1 === $pass2) {
        // Actualizar la contraseña en la base de datos (sin encriptar)
        $update = $mysqli->query("UPDATE usuarios SET pass = '".$pass1."' WHERE user = '".$username."'");

        if ($update) {
            echo "Se actualizó su contraseña correctamente";
        } else {
            echo "Error al actualizar la contraseña: " . $mysqli->error;
        }
    } else {
        echo "Las contraseñas nuevas no coinciden";
    }
}
?>