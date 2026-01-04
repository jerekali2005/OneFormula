<?php
session_start();

if (isset($_POST['email']) && isset($_POST['password'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Conectar a la base de datos
    $conexion = mysqli_connect("localhost", "root", "", "prueba");

    if (!$conexion) {
        die("ERROR 404, No se conectó");
    }

    // Escapar los valores para evitar inyecciones SQL
    $correo = mysqli_real_escape_string($conexion, $email);
    $contraseña = mysqli_real_escape_string($conexion, $password);

    // Preparar consulta para verificar el usuario y la contraseña
    $consulta = "SELECT IDes, userES FROM user_admin WHERE mailES = ? AND passES = ?";
    $stmt = $conexion->prepare($consulta);

    if ($stmt === false) {
        die("Error en la preparación de la consulta: " . $conexion->error);
    }

    $stmt->bind_param("ss", $correo, $contraseña);
    $stmt->execute();
    $stmt->bind_result($IDes, $usernameES);
    $stmt->fetch();

    if ($IDes) {
        // Almacenar el ID y nombre de usuario en la sesión
        $_SESSION['IDes'] = $IDes;
        $_SESSION['userES'] = $usernameES;
    
        // Redirigir al lobby
        header("Location: cargarnoti/Load_new.php");
        exit();
    } else {
        echo '<h1 class="bad">Usuario no autenticado</h1>';
    }

    // Cerrar la consulta y la conexión
    $stmt->close();
    mysqli_close($conexion);
} else {
    echo '<h1 class="bad">Por favor, complete todos los campos</h1>';
}
?>