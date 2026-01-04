<?php
// Inicia la sesión
session_start();

// Verifica si el usuario está autenticado
if (!isset($_SESSION['user'])) {
    // Redirige al usuario a la página de inicio de sesión si no está autenticado
    header("Location: PBD/Login.php");
    exit();
}

// Conexión a la base de datos
$servername = "localhost";
$username_db = "root";
$password_db = "";
$dbname = "prueba";

// Obtén el nombre de usuario de la sesión
$username = $_SESSION['user'];


$conn = new mysqli($servername, $username_db, $password_db, $dbname);

// Verifica la conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Consulta para obtener datos del usuario (nombre de usuario, monedas, etc.)
$sql = "SELECT user, Coin, formucoin, picture FROM usuarios WHERE user = ?"; // Se usa un marcador de posición "?"
$stmt = $conn->prepare($sql);

// Verifica si la consulta se preparó correctamente 
if ($stmt === false) {
    die("Error en la consulta SQL: " . $conn->error);
}

// Vincula el parámetro
$stmt->bind_param("s", $username);
$stmt->execute();
$stmt->bind_result($username, $coin, $formucoin, $picture);
$stmt->fetch();
$stmt->close();


// Puedes almacenar los datos en variables de sesión si lo prefieres
$_SESSION['username'] = $username;
$_SESSION['coin'] = $coin;
$_SESSION['formucoin'] = $formucoin;
$_SESSION['picture'] = $picture;

if ($picture) {
    $_SESSION['picture'] = 'data:image/png;base64,' . base64_encode($picture);
} else {
    $_SESSION['picture'] = 'ruta/por_defecto.png'; // Ruta a una imagen predeterminada si no hay imagen
}


?>