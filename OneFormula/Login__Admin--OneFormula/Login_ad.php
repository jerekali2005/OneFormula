
<!DOCTYPE html>
<html>
<head>
    <title>Ingrese a su cuenta</title>
    <link rel="stylesheet" type="text/css" href="stylecss/ad.css">
    <style>
        body {
            background: url('FONDO.png') no-repeat;
            background-size: cover;
        }
    </style>
</head>
<body>
    <center>
        <div class="wrapper">  
            <form method="POST" action="LOG.php" enctype="multipart/form-data"> <!-- Aquí cambiamos para apuntar al archivo PHP -->
                <h1> Login De Escuderias </h1>
                <h1> Ingresar sus credenciales </h1>
                <input class="b1" placeholder="Correo" type="text" name="email" required><br><br>
                <input class="b2" placeholder="Contraseña" type="password" name="password" required><br><br>
                <center>
                    <button class="b5"><a href="../PBD/Login.php">Regresar al Login Principal</a></button>
                    <input class="b4" type="submit" value="Iniciar_Sesion">
                </center>
            </form>
        </div>
    </center>
</body>
</html>

