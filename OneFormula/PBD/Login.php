<!DOCTYPE html> 
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
        <link rel="stylesheet" href="style.css" type="text/css">
        <title>Login | OneFormula</title>
    </head>

    <body>
            <!--ESTO ES LA CREACION DE CUENTA Parte derecha -->
            
            <div class="container" id="container">
                <div class="form-container sign-up">
                    <form action="Login.php" method="POST">
                        <h1>Crear cuenta</h1>
                        <span>cree una nueva cuenta</span>
                        <form action="Login.php" method="POST">
                            <div class="form-group">
                                <input class="form-control" placeholder="usuario" name="username" id="sign-username" type="text" autofocus>
                            </div>
                            <div class="form-group">
                                <input class="form-control" placeholder="Correo" name="email" id="sign-email" type="text" autofocus>
                            </div>
                            <div class="form-group">
                                <input class="form-control" placeholder="Contraseña" name="password" id="sign-password" type="password">
                            </div>
                            <a href="../RecPass/passreset.php">Olvidaste tu contraseña?</a>
                            <input type="submit" name="crear" text="Iniciar Sesion">
                        </form>
                    </form>
                </div>
                <!--ESTO ES EL INICIO DE SESION Parte izquierda -->

                <!--form action="validacion_login.php" method="post"-->

                <div class="container" id="container">
                    <div class="form-container sign-in">
                            
                        <form action="validacion_login.php" method="post"> 

                                <h1>Iniciar sesion</h1>
                                <span>ingrese sus credenciales</span>
                            
                                <form action="Login.php" method="POST">
                                    
                                    <div class="form-group">
                                        <input class="form-control" placeholder="Correo" name="email" id="log-email" type="text" autofocus>
                                    </div>
                                    <div class="form-group">
                                        <input class="form-control" placeholder="Contraseña" name="password" id="log-password" type="password">
                                    </div>
                                    <a href="../RecPass/passreset.php">Olvidaste tu contraseña?</a>

                                    
                                    <input type="submit" value="Iniciar Sesion">
                                </form>
                            </form>
                    </div>
                </div>

                

                <div class="toggle-container" >
                    <div class="toggle">


                        <div class="toggle-panel toggle-left">

                            <h1>Bienvenido!</h1>

                            <!-- transicion de crear cuenta a login-->
                            
                            <p>Complear con sus datos personales para crear su cuenta.</p>
                            
                            <button class="hidden" id="login">Iniciar sesion</button>  
                        
                        </div>
                        
                        <div class="toggle-panel toggle-right">
                            
                            <h1>Bienvenido!</h1>

                            <!-- transicion de login a crear cuenta-->
                            
                            <p>Completar con sus datos para inciar sesion.</p>     
                            
                            <button class="hidden" id="register">Crear cuenta</button>
                        </div>
                    
                    </div>
                
                </div>
            
            </div>
    
            <script src="script.js"></script>
            <button class="b1"><a href="../Login__Admin--OneFormula/index.php">Es usted una escuderia? registrese aqui en su lugar</a></button>
    </body>
</html>

<?php
if (isset($_POST['crear'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $email = $_POST['email'];
    
    // Conexión a la base de datos
    $con = mysqli_connect("localhost", "root", "", "prueba");
    
    // Verificar la conexión
    if (!$con) {
        die("ERROR 404, No se conectó: " . mysqli_connect_error());
    } else {
        $picture = '../Abstract10/images/default.png'; // Ruta a la imagen por defecto

        // Preparar la consulta para insertar el nuevo usuario
        $stmt = $con->prepare("INSERT INTO usuarios(userid, user, pass, mail, picture) VALUES (null, ?, ?, ?, ?)");
        $stmt->bind_param("ssss", $username, $password, $email, $picture); // 'ssss' para 4 strings
        
        if ($stmt->execute()) {
            // Obtener el ID del nuevo usuario creado
            $userid = $con->insert_id;

            // Insertar el objeto con id_obj = 2 en el inventario del nuevo usuario
            $sql_inventory = "INSERT INTO inventario (userid, id_objeto, nombre, descripcion, img) 
                              SELECT ?, id_obj, nombre, descripcion, img 
                              FROM item_list 
                              WHERE id_obj = 9";

            // Preparar y ejecutar la consulta de inserción en el inventario
            $stmt_inventory = $con->prepare($sql_inventory);
            $stmt_inventory->bind_param("i", $userid); // 'i' para un entero
            
            if ($stmt_inventory->execute()) {
                echo "Usuario y objeto insertados correctamente.";
            } else {
                echo "Error al insertar el objeto en el inventario: " . $con->error;
            }
            $stmt_inventory->close();
        } else {
            echo "Error al crear el usuario: " . $stmt->error;
        }

        $stmt->close();
        mysqli_close($con);
    }
}
?>

