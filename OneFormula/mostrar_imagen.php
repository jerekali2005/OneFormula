<?php
// Conexión a la base de datos
$servername = "localhost";
$username_db = "root";
$password_db = "";
$dbname = "prueba";

$conn = new mysqli($servername, $username_db, $password_db, $dbname);

// Verifica la conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Verificar si se ha proporcionado un ID válido
if (isset($_GET['new_id'])) {
    $new_id = intval($_GET['new_id']);
    
    // Consulta para obtener la imagen
    $sql = "SELECT img FROM noticias WHERE new_id = ?";
    $stmt = $conn->prepare($sql);
    if ($stmt === false) {
        die("Error en la consulta SQL: " . $conn->error);
    }
    
    $stmt->bind_param("i", $new_id);
    $stmt->execute();
    $stmt->bind_result($img);
    $stmt->fetch();
    
    // Verifica si se ha encontrado una imagen
    if ($img) {
        header("Content-type: image/png"); // Cambia esto al formato adecuado de la imagen (png, jpg, etc.)
        echo $img; // Mostrar los datos binarios de la imagen
    } else {
        echo "Imagen no encontrada.";
    }

    $stmt->close();
} else {
    echo "ID de noticia no proporcionado.";
}

$conn->close();
?>