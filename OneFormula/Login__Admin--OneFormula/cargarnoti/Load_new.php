<?php
// Conexión a la base de datos
$host = "localhost";
$dbname = "prueba";
$username = "root";
$password = "";

$conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);

// Verificamos si el ID de la noticia está disponible, si no se asigna una ID por defecto
$id_noticia = isset($_GET['id']) ? $_GET['id'] : 1;

// Obtener los datos actuales de la noticia
$query = $conn->prepare("SELECT * FROM noticias WHERE new_ID = :id");
$query->bindParam(':id', $id_noticia);
$query->execute();
$noticia = $query->fetch(PDO::FETCH_ASSOC);

// Si el formulario fue enviado, actualizar los datos
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Manejar la selección de ID de noticia
    if (isset($_POST['noticia_id'])) {
        $id_noticia = $_POST['noticia_id'];
        
        // Obtener los datos de la noticia seleccionada
        $query = $conn->prepare("SELECT * FROM noticias WHERE new_ID = :id");
        $query->bindParam(':id', $id_noticia);
        $query->execute();
        $noticia = $query->fetch(PDO::FETCH_ASSOC);
    }

    // Manejo de otros campos del formulario
    $header = $_POST['header']; // Campo para el encabezado
    $titulo = $_POST['title']; // Título
    $cuerpo = $_POST['body']; // Cuerpo de la noticia

    // Manejo de la imagen subida
    $imagen = null; // Inicializar la variable de imagen
    if (!empty($_FILES['image']['name'])) {
        $imagen = file_get_contents($_FILES['image']['tmp_name']); // Obtener el contenido del archivo
    }

    // Llamar al procedimiento almacenado para actualizar la noticia
    $query_update = $conn->prepare("CALL actualizar_noticia(:id, :header, :cuerpo, :titulo, :imagen)");

// Asignar parámetros en el orden correcto
    $query_update->bindParam(':id', $id_noticia);
    $query_update->bindParam(':header', $header);
    $query_update->bindParam(':cuerpo', $cuerpo); // Aquí asegúrate de que es el cuerpo
    $query_update->bindParam(':titulo', $titulo); // Aquí asegúrate de que es el título
    $query_update->bindParam(':imagen', $imagen, PDO::PARAM_LOB); // Vincular el BLOB si hay imagen

    $resultado = $query_update->execute();

    if ($resultado) {
        
    } else {
        echo "Error al actualizar la noticia.";
    }
}

// Obtener la lista de ID de noticias para el selector
$query_ids = $conn->prepare("SELECT new_ID FROM noticias LIMIT 10");
$query_ids->execute();
$noticias_ids = $query_ids->fetchAll(PDO::FETCH_COLUMN);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Noticia - Escudería</title>
    <link rel="stylesheet" href="styles.css"> <!-- Conexión con el archivo CSS -->
</head>
<body>

<form action="" method="POST" enctype="multipart/form-data">
    <h1>Editar Noticias de Escudería</h1>
    
    <div class="field-group">
        <label for="noticia_id">Seleccionar el numero de noticia:</label>
        <select id="noticia_id" name="noticia_id" onchange="this.form.submit()">
            <option value="">Seleccione una noticia</option>
            <?php foreach ($noticias_ids as $id): ?>
                <option value="<?php echo $id; ?>" <?php echo ($id == $id_noticia) ? 'selected' : ''; ?>><?php echo $id; ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="field-group">
        <label for="header">Encabezado:</label>
        <input type="text" id="header" name="header" value="<?php echo isset($noticia['header']) ? htmlspecialchars($noticia['header']) : ''; ?>" required>
    </div>

    <div class="field-group">
        <label for="title">Título:</label>
        <input type="text" id="title" name="title" value="<?php echo isset($noticia['tittle']) ? htmlspecialchars($noticia['tittle']) : ''; ?>" required>
    </div>

    <div class="field-group">
        <label for="body">Cuerpo de la noticia:</label>
        <textarea id="body" name="body" rows="10" cols="50" required><?php echo isset($noticia['body']) ? htmlspecialchars($noticia['body']) : ''; ?></textarea>
    </div>

    <div class="field-group">
        <label>Imagen actual:</label>
        <?php if (isset($noticia['img'])): ?>
            <img src="data:image/jpeg;base64,<?php echo base64_encode($noticia['img']); ?>" alt="Imagen actual" style="max-width: 200px;">
        <?php else: ?>
            <p>No hay imagen disponible.</p>
        <?php endif; ?>
    </div>

    <div class="field-group">
        <label for="image">Subir nueva imagen:</label>
        <input type="file" id="image" name="image">
    </div>

    <input type="submit" value="Actualizar noticia" class="btn-16">
    <button class="bott"><a href="../Login_ad.php">Regresar</a></button>
</form>

</body>
</html>