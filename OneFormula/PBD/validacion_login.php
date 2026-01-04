<?php
session_start();

if (isset($_POST['email']) && isset($_POST['password'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $conexion = mysqli_connect("localhost", "root", "", "prueba");

    if (!$conexion) {
        die("ERROR 404, No se conectó");
    }

    // Escapar los valores para evitar inyecciones SQL
    $email = mysqli_real_escape_string($conexion, $email);
    $password = mysqli_real_escape_string($conexion, $password);

    // Consulta para verificar el correo y la contraseña, y obtener el nombre de usuario
    $consulta = "SELECT userid, user, Coin, check_in, last_login FROM usuarios WHERE mail = ? AND pass = ?";
    $stmt = $conexion->prepare($consulta);

    // Verificación de la preparación de la consulta
    if ($stmt === false) {
        die("Error en la preparación de la consulta: " . $conexion->error);
    }

    $stmt->bind_param("ss", $email, $password);
    $stmt->execute();
    $stmt->bind_result($userid, $username, $coins, $check_in, $last_login);
    $stmt->fetch();

    if ($userid) {
        // Almacenar el userid y el nombre de usuario en la sesión
        $_SESSION['userid'] = $userid;
        $_SESSION['user'] = $username;  // Almacena el nombre de usuario para ser usado posteriormente

        // Liberar el resultado de la consulta antes de proceder
        $stmt->close();

        // Verificar si es el primer login del día
        $hoy = date("Y-m-d");

        if ($last_login !== $hoy) {
            // Incrementar check_in y sumar 100 monedas
            $check_in++;
            $coins += 100;

            // Actualizar la base de datos con los nuevos valores
            $updateQuery = "UPDATE usuarios SET check_in = ?, Coin = ?, last_login = ? WHERE userid = ?";
            $updateStmt = $conexion->prepare($updateQuery);

            // Verificación de la preparación de la consulta de actualización
            if ($updateStmt === false) {
                die("Error en la preparación de la actualización: " . $conexion->error);
            }

            $updateStmt->bind_param("iisi", $check_in, $coins, $hoy, $userid);
            $updateStmt->execute();
            $updateStmt->close();

            // Mostrar un modal (puedes personalizarlo en el frontend con CSS/JS)
            echo '<div id="rewardModal" class="modal">
                    <div class="modal-content">
                        <span class="close">&times;</span>
                        <p>Gracias por entrar hoy, ten un pequeño regalo de 100 monedas.</p>
                    </div>
                  </div>';
            echo '<script>
                    var modal = document.getElementById("rewardModal");
                    var span = document.getElementsByClassName("close")[0];
                    modal.style.display = "block";
                    span.onclick = function() {
                        modal.style.display = "none";
                    }
                  </script>';
        }

        // Redirigir al lobby después de cerrar el modal
        echo '<script>setTimeout(function() { window.location.href = "../Abstract10/index.php"; }, 3000);</script>';
        exit();
    } else {
        echo '<h1 class="bad">Usuario no autenticado</h1>';
    }

    // Cerrar el statement y la conexión
    $stmt->close();
    mysqli_close($conexion);
} else {
    echo '<h1 class="bad">Por favor, complete todos los campos</h1>';
}
?>