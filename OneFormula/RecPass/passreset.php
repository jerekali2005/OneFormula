<!DOCTYPE html> 
<html>
<head>
    <title>Correo De Reestablecimiento De Contraseña</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="style/passtyle.css">
</head>
<body style="background: url('passback.jpg') no-repeat; background-size: cover;">
    <center>
        <label>  </label>
        <form method="POST" action="enviar.php">      
        <!-- Cambiado action a "enviar.php" -->
            <h1><b> Reestablecer contraseña </b></h1>

            <input class="b2" type="correo" placeholder="correo de recuperacion" name="email" required=""><br><br>

            <button type="submit" class="b1">Enviar correo de recuperacion</button>         <!-- Cambiado <a> por submit -->
        </form>
    </center>
</body>

<?php
if(isset($_POST['email'])) {                                                                // Cambiado de 'crear' a 'email'
    $recipient_email = $_POST['email'];
    $con = mysqli_connect("localhost", "root", "", "prueba");
}
?>