<!DOCTYPE html>
<html>
<head>
    <title>Bienvenido a ONEformula</title>
    <link rel="stylesheet" href="apost.css" type="text/css">
    <style>
        /* Incluye el CSS aquí o en el archivo externo */
        .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 100vh;
            padding: 20px;
        }

        .form-wrapper {
            flex: 1;
            background: rgba(0, 0, 0, 0.6);
            padding: 20px;
            border-radius: 20px;
            margin-right: 20px;
        }

        .gif-wrapper {
            flex: 1;
            position: relative;
            height: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .gif-fullscreen {
            max-width: 100%;
            max-height: 100%;
            display: none; /* Ocultar inicialmente */
        }

        #placeholderImage {
            display: block; /* Mostrar inicialmente */
        }

        .modal-content {
            display: none; /* Ocultar el modal al principio */
        }

        .modal {
            display: none; /* Ocultar el modal al principio */
        }
    </style>
</head>
<body>

<div class="container">
    <div class="form-wrapper">
        <form method="POST">
            <h1><b>Juego de Carreras</b></h1>
            <p> Al presionar el botón se le desplegará
            una lista de 3 opciones de autos que competirán en una carrera. Al seleccionar una, comenzará la carrera.
            Seleccione el color del auto que cree que ganará la carrera por una chance de obtener 1000 monedas! </p>
            
            <div class="button-box">
                <div class="dropdown">
                    <h1> Seleccione una Opción</h1>
                    <div class="dropdown-content">
                        
                        <button class="option1" name="opcion" value="azul">Azul</button>
                        <button class="option2" name="opcion" value="verde">Verde</button>
                        <button class="option3" name="opcion" value="nar">Naranja</button>
                    </div>
                </div>
            </div>
            <button class="b5"><a href="../menu/battle.php">Regresar</a></button>
        </form>
        
    </div>

    <div class="gif-wrapper">
        <img id="placeholderImage" src="placeholder_race.png" alt="Placeholder" class="gif-fullscreen">
        <img id="modalImage" src="" alt="Carrera" class="gif-fullscreen">
    </div>
</div>


</body>
</html>

<script>
    var placeholderImage = document.getElementById("placeholderImage");
    var modalImage = document.getElementById("modalImage");

    function showGif(gifSrc, message) {
        placeholderImage.style.display = "none";
        modalImage.src = gifSrc;
        modalImage.style.display = "block";

        setTimeout(function() {
            modalImage.style.display = "none";
            placeholderImage.style.display = "block";
            alert(message);
        }, 16000); // Tiempo en milisegundos para mostrar el gif
    }
</script>

<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_SESSION['user'])) {
        $username = $_SESSION['user'];

        // Conectar a la base de datos
        $servername = "localhost";
        $username_db = "root";
        $password_db = "";
        $dbname = "prueba";

        $conn = new mysqli($servername, $username_db, $password_db, $dbname);

        if ($conn->connect_error) {
            die("La conexión falló: " . $conn->connect_error);
        }

        // Consultar las monedas del usuario
        $sql = "SELECT Coin FROM usuarios WHERE user = '$username'";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $cantidad_monedas = $row['Coin'];

            if (isset($_POST['opcion'])) {
                $selected_option = $_POST['opcion'];

                $imagenes = [
                    'azul' => 'Azul.gif',
                    'verde' => 'verde.gif',
                    'nar' => 'Naranja.gif'
                ];
                $keys = array_keys($imagenes);
                $imagen_aleatoria_key = $keys[array_rand($keys)];
                $imagen_aleatoria = $imagenes[$imagen_aleatoria_key];

                if ($selected_option == $imagen_aleatoria_key) {
                    $cantidad_monedas += 1000;
                    $message = "¡Ganaste! Ahora tienes $cantidad_monedas monedas.";
                } else {
                    $cantidad_monedas -= 500;
                    $message = "Perdiste. Ahora tienes $cantidad_monedas monedas.";
                }

                // Actualizar las monedas del usuario en la base de datos
                $sql_update = "UPDATE usuarios SET Coin = $cantidad_monedas WHERE user = '$username'";
                $conn->query($sql_update);

                echo "<script>
                        showGif('$imagen_aleatoria', '$message');
                      </script>";
            } else {
                echo "<center><p>Seleccione una opción</p></center>";
            }
        } else {
            echo "<center><p>Usuario no encontrado</p></center>";
        }

        $conn->close();
    } else {
        echo "<center><p>Debe iniciar sesión primero</p></center>";
    }
}







