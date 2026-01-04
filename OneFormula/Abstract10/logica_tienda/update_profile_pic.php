<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Conexión a la base de datos
    $conn = new mysqli("localhost", "root", "", "prueba");

    // Verifica la conexión
    if ($conn->connect_error) {
        die("Conexión fallida: " . $conn->connect_error);
    }

    // Obtener el nombre del avatar seleccionado
    $avatarName = $_POST['avatar'];
    $avatarPath = "../images/avatars/" . $avatarName; // Asegúrate de que la ruta sea correcta

    // Verificar que el archivo exista
    if (file_exists($avatarPath)) {
        // Leer el contenido del archivo
        $avatarData = file_get_contents($avatarPath);

        // Actualizar la imagen de perfil en la base de datos
        $sql = "UPDATE usuarios SET picture = ? WHERE userid = ?";
        $stmt = $conn->prepare($sql);

        // Utilizar send_long_data para manejar datos binarios
        $stmt->bind_param("bi", $null, $_SESSION['userid']); // "b" indica binario
        $stmt->send_long_data(0, $avatarData); // Enviar los datos binarios

        // Ejecutar la consulta
        if ($stmt->execute()) {
            echo "Imagen de perfil actualizada con éxito.";
            header("Location: ../contacto.php");
        } else {
            echo "Error al actualizar la imagen de perfil: " . $stmt->error;
        }

        $stmt->close();
    } else {
        echo "El avatar seleccionado no existe. Verifica el path: " . $avatarPath; // Mensaje más detallado
    }

    // Cerrar la conexión
    $conn->close();
} else {
    echo "Método de solicitud no permitido.";
}
