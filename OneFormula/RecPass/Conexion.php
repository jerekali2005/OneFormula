<?php
$servidor="localhost";
$usuario="root";
$password="";
$db="prueba";

$mysqli = new mysqli($servidor, $usuario, $password, $db);

if ($mysqli->connect_error) {
    die("Error de conexión: " . $mysqli->connect_error);
}
?>