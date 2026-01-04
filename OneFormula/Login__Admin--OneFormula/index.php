<?php
require_once('conexion.php');

if (empty($_POST['nombreES']) || empty($_POST['mailCONTACTO'])) {
    
} else {
    $nombreES = $_POST['nombreES'];
    $mailCONTACTO = $_POST['mailCONTACTO'];
    $passwordES = $_POST['passwordES'];

    // Procesar el archivo subido
    if (isset($_FILES['cert']) && $_FILES['cert']['error'] == 0) {
        // Leer el contenido del archivo como binario
        $certificado = file_get_contents($_FILES['cert']['tmp_name']);

        // Escapar los datos binarios para su inserción en la base de datos
        $certificado = $conexion->real_escape_string($certificado);

        // Inserción en la base de datos
        $query = "INSERT INTO user_admin (userES, mailES, passES, certificado) VALUES ('$nombreES', '$mailCONTACTO', '$passwordES', '$certificado')";
        $resultado = $conexion->query($query);

        if ($resultado) {
            echo "Se han insertado los datos correctamente.";
        } else {
            // Mostrar el error específico
            echo "No se han cargado los datos. Error: " . $conexion->error;
        }
    } else {
        echo "No se ha subido un archivo válido.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Ingreso de Datos de Escudería</title>
    <body style="background: url('FONDO2.jpg') no-repeat; background-size: cover;">
    <link rel="stylesheet" type="text/css" href="stylecss/style.css">
</head>
<body>
    <center>
    <div class="wrapper">  
        <form method="POST" enctype="multipart/form-data">
            <h1>Datos a Verificar</h1>
            <h1>Ingresar los datos correspondientes</h1>

            <input class="b1" placeholder="Nombre de la escuderia:" type="text" name="nombreES"><br><br>
            <input class="b2" placeholder="Introduzca mail de contacto:" type="text" name="mailCONTACTO"><br><br>
            <input class="b2" placeholder="Contraseña" type="password" name="passwordES"><br><br>
            <input class="b3" placeholder="Foto de certificado: " type="file" name="cert" required=""><br><br>

            <center>
                <button class="b5"><a href="../PBD/Login.php">Regresar</a></button>
                <input class="b6" type="submit" name="Guardar" value="Guardar">
                <button class="b5"><a href="Login_ad.php">Login_escuderia</a></button>
            </center>
        </form>
    </div>
    </center>
</body>
</html>