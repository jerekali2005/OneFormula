<head> 
    <link rel="stylesheet" type="text/css" href="style.css">
    <link href='https://fonts.googleapis.com/css?family=Open+Sans:400,300,700' rel='stylesheet' type='text/css'>
</head>

<body>
<div class="container">
  <div class="frame">
    <div class="nav">
      <ul class="links">
        <li class="signin-active"><a class="btn">Sign in</a></li>
        <li class="signup-inactive"><a class="btn">Sign up </a></li>
      </ul>
    </div>
    <div ng-app ng-init="checked = false">
        <form class="form-signin" action="login.php" method="POST">
            <label> Usuario </label> <input class="form-control" type="text" name="usuario"> <br><br>
            <label> Clave </label> <input class="form-control" type="text" name="clave"> <br><br>
            <input class="form-control" type="submit" name="enviar" text="Enviar">
        </form>
    </div>
</body>


<?php

if(isset($_POST['enviar']))
    {
    $usuario = $_POST['usuario'];
    $clave = $_POST['clave'];
    $con = mysqli_connect("localhost", "root", "", "prueba");

    if (!$con) 
        echo "No se conectó ";
    else    
        {
        $sql = "INSERT INTO usuarios(id,usuario,clave,tipo) 
                        VALUES (null, '$usuario', '$clave',1)";

        if (mysqli_query($con, $sql)) 
        {
        //redireccionar a la pag siguiente
        } 
        else 
        echo "No se cargó";

        mysqli_close($con);

        }  
   
    }
?>





