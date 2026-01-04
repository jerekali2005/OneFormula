<?php

// Consulta a la base de datos para obtener los datos del objeto
$query = "SELECT nombre, price, img, rareza FROM item_list WHERE id_obj = ?";
$stmt = $conn->prepare($query);

// Verificar si la preparación de la consulta fue exitosa
if (!$stmt) {
    error_log("Error en la preparación de la consulta: " . $conn->error);
    return; // Evitar cualquier salida directa
}

// Continuar si la consulta es válida
$stmt->bind_param("i", $id_obj);
$stmt->execute();
$result = $stmt->get_result();

// Verifica si se encontró el objeto
if ($result->num_rows > 0) {
    // Obtén los datos del objeto
    $row = $result->fetch_assoc();
    $nombre = $row['nombre'];
    $precio = $row['price'];
    $imagen = base64_encode($row['img']); // Si el campo img es un longblob
    $rareza = $row['rareza']; // Asumiendo que tienes un campo 'rareza' en tu base de datos
} else {
    // Si no se encuentra el objeto, puedes manejar un mensaje de error o un valor por defecto
    $nombre = "Objeto no encontrado";
    $precio = 0;
    $imagen = ""; // Imagen por defecto o vacía
    $rareza = "grey"; // Valor por defecto para rareza
}

// Generar la clase para el contenedor según la rareza
$rareza_class = strtolower($rareza); // Convirtiendo a minúsculas para que coincida con las clases CSS
?>
<div class="store-item <?php echo htmlspecialchars($rareza_class); ?>" style="background-image: url('data:image/png;base64,<?php echo htmlspecialchars($imagen); ?>')">
    <div class="store-item-shadow" onclick="purchaseItem(<?php echo intval($id_obj); ?>)"></div>
    <div class="store-item-details1" onclick="purchaseItem(<?php echo intval($id_obj); ?>)">
        <h1><?php echo htmlspecialchars($nombre); ?></h1>
    </div>
    <div class="store-item-price" onclick="purchaseItem(<?php echo intval($id_obj); ?>)">
        <img src="gifs/Moneda Verde.gif" alt="FormulaCoins" class="coin-icon"> <?php echo intval($precio); ?>
    </div>
</div>

<script>
function purchaseItem(id_obj) {
    alert("ID del objeto: " + id_obj); // Muestra el ID al hacer clic
    fetch('../purchase_item.php?id_obj=' + id_obj)
        .then(response => {
            if (!response.ok) {
                throw new Error('Error en la respuesta del servidor: ' + response.statusText);
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                alert('¡Compra exitosa!');
            } else {
                alert(data.message || 'Error desconocido.');
            }
        })
        .catch(error => {
            alert('Hubo un problema: ' + error.message);
        });
}
</script>





