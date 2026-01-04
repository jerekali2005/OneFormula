<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consulta de Campeonatos por Piloto</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <style>

@font-face {
  font-family: 'F1';
  src: url('Formula1-Regular.otf') format('truetype');
 
}

        /* Fondo en movimiento */
        body {
            margin: 0;
            font-family: 'F1';
            background: linear-gradient(45deg, #333 25%, #900000 75%);
            background-size: 200% 200%;
            animation: gradientAnimation 10s ease infinite;
            color: #f4f4f9;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            min-height: 100vh;
        }

      

        /* Encabezado */
        h1 {
            color: #f4f4f9;
            font-size: 2em;
            margin-bottom: 20px;
        }

        /* Formulario */
        form {
            background-color: rgba(0, 0, 0, 0.8);
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            margin-bottom: 20px;
            width: 100%;
            max-width: 400px;
            text-align: center;
        }

        label {
            font-weight: bold;
            color: #ff4d4d;
            display: block;
            margin-bottom: 10px;
        }

        input[type="text"] {
            width: calc(100% - 20px);
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ff4d4d;
            border-radius: 4px;
            font-size: 16px;
            background-color: #333;
            color: #f4f4f9;
        }

        button {
            background-color: #ff4d4d;
            color: white;
            border: none;
            padding: 10px 20px;
            font-size: 16px;
            font-weight: bold;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s, transform 0.2s;
        }

        button:hover {
            background-color: #b30000;
            transform: scale(1.05);
        }

        /* Tabla */
        table {
            width: 100%;
            max-width: 600px;
            margin-top: 20px;
            border-collapse: collapse;
            text-align: left;
            background-color: rgba(0, 0, 0, 0.8);
            color: #f4f4f9;
            border-radius: 8px;
            overflow: hidden;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #444;
        }

        th {
            background-color: #900000;
            color: white;
            font-weight: bold;
            text-align: center;
        }

        td {
            text-align: center;
        }

        /* Imagen de la bandera */
        img {
            width: 40px;
            height: auto;
            border-radius: 4px;
        }

        /* Mensaje de error cuando no hay resultados */
        p {
            background-color: #ffdddd;
            color: #b30000;
            border: 1px solid #b30000;
            padding: 10px;
            border-radius: 4px;
            width: 100%;
            max-width: 400px;
            text-align: center;
        }
    </style>
</head>
<body>
    <h1>Consulta de Campeonatos por Piloto</h1>
    <form method="POST" action="">
        <label for="apellido">Apellido del piloto:</label>
        <input type="text" id="apellido" name="apellido" placeholder="Ingresa el apellido" required>
        <button type="submit">Buscar</button>
    </form>

    <?php
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $servername = "localhost";
        $username = "root";
        $password = "";
        $dbname = "f1";

        $conn = new mysqli($servername, $username, $password, $dbname);

        if ($conn->connect_error) {
            die("Conexión fallida: " . $conn->connect_error);
        }

        $apellido = $conn->real_escape_string($_POST['apellido']);

        // Consulta SQL para obtener los datos del piloto, incluyendo la nacionalidad y escudería
        $sql = "SELECT pilotos.nombre AS Nombre, pilotos.apellidos AS Apellidos, 
                       pilotos.nacionalidad AS Nacionalidad, pilotos.escuderia AS Escuderia, 
                       campeones.año_campeonato AS Año_Campeonato
                FROM campeones
                JOIN pilotos ON campeones.piloto_id = pilotos.id
                WHERE pilotos.apellidos = '$apellido'
                ORDER BY campeones.año_campeonato";

        $result = $conn->query($sql);

        if ($result) {
            if ($result->num_rows > 0) {
                echo "<h2>Resultados para: $apellido</h2>";
                echo "<table>";
                echo "<tr><th>Nombre</th><th>Apellido</th><th>Nacionalidad</th><th>Escudería</th><th>Año del Campeonato</th></tr>";
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>
                            <td>" . $row["Nombre"] . "</td>
                            <td>" . $row["Apellidos"] . "</td>
                            <td>" . $row["Nacionalidad"] . "</td>
                            <td>" . $row["Escuderia"] . "</td>
                            <td>" . $row["Año_Campeonato"] . "</td>
                          </tr>";
                }
                echo "</table>";
            } else {
                echo "<p>No se encontraron campeonatos para el apellido ingresado.</p>";
            }
        } else {
            echo "Error en la consulta SQL: " . $conn->error;
        }

        $conn->close();
    }
    ?>
</body>
</html>
