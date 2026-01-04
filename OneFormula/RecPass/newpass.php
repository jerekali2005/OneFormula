<!DOCTYPE html>
<html>
<head>
    <title>Reestablecimiento Contraseña</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="style/newstyle.css">
</head>
<body style="background: url('newpassbk.jpg') no-repeat; background-size: cover;">
    <center>
        <div class="wrapper">  
            <form method="POST" action="Reset.php">
                <h1><b>Complete los Datos</b></h1>
                <div class="input-box">
                    <input class="b1" placeholder="Usuario" name="username" id="sign-username" type="text" autofocus>
                </div>
                <div class="input-box">
                    <input class="b1" placeholder="Nueva contraseña" name="pass1" id="pass1" type="password">
                </div>
                <div class="input-box">
                    <input class="b1" placeholder="Repetir contraseña" name="pass2" id="pass2" type="password">
                </div>
                <button type="submit" class="b2">Reestablecer</button>
            </form>
        </div>
    </center>
</body>
</html>
