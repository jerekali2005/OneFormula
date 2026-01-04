<?php
session_start();

// Conexión a la base de datos
$servername = "localhost"; 
$username_db = "root"; 
$password_db = ""; 
$dbname = "prueba"; 

// Crear la conexión
$conn = new mysqli($servername, $username_db, $password_db, $dbname);

// Verificar la conexión
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$userid = $_SESSION['userid']; 
$username = $_SESSION['user'];  // Asumo que ya tienes el usuario almacenado en la sesión

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $correctas = [1, 3, 1, 1, 3]; // Respuestas correctas predefinidas

    // Recoger las respuestas enviadas
    $opcion_elegida = [
        $_POST['p0'], 
        $_POST['p1'], 
        $_POST['p2'], 
        $_POST['p3'], 
        $_POST['p4']
    ];

    $correct_count = 0;

    // Comparar las respuestas del usuario con las correctas
    for ($i = 0; $i < count($correctas); $i++) {
        if (isset($opcion_elegida[$i]) && $opcion_elegida[$i] == $correctas[$i]) {
            $correct_count++;
        }
    }

    // Calcular monedas ganadas
    $coins_earned = $correct_count * 50;

    // Actualizar las monedas del usuario en la base de datos usando placeholders
    $sql = "UPDATE usuarios SET Coin = Coin + ? WHERE user = ?";
    $stmt = $conn->prepare($sql);
    
    // Verificar si la preparación de la consulta fue exitosa
    if ($stmt) {
        // 'i' para el valor entero de las monedas, 's' para el nombre de usuario (string)
        $stmt->bind_param('is', $coins_earned, $username);
        $stmt->execute();
        $stmt->close();
    } else {
        echo "Error en la preparación de la consulta: " . $conn->error;
    }

    // Mostrar resultado y redirigir
    echo "<script>
            alert('Respuestas correctas: $correct_count. Monedas ganadas: $coins_earned');
            setTimeout(function(){ window.location.href = 'index.php'; }, 3000);
          </script>";
}

// Cerrar la conexión
$conn->close();
?>
