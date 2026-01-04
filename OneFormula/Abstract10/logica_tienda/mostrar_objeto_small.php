<?php

// Consulta a la base de datos para obtener los datos del objeto
$query = "SELECT nombre, price, img, rareza FROM item_list WHERE id_obj = ?";
$stmt = $conn->prepare($query);

// Verificar si la preparación de la consulta fue exitosa
if (!$stmt) {
    die("Error en la preparación de la consulta: " . $conn->error);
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
    <div class="store-item-details1">
        
    </div>
    <div class="store-item-price" onclick="purchaseItem(<?php echo intval($id_obj); ?>)">
        <img src="gifs/Moneda Verde.gif" alt="FormulaCoins" class="coin-icon"> <?php echo $precio; ?>
    </div>
</div>

<!-- Contenedor para los fuegos artificiales -->
<div id="fireworks"></div>

<script>
function purchaseItem(id) {
    fetch('purchase_item.php?id_obj=' + id)
        .then(response => {
            if (!response.ok) {
                throw new Error('Error en la respuesta del servidor: ' + response.statusText);
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                alert('¡Compra exitosa!');
                playConfettiEffect(); // Llama al efecto de confeti
            } else {
                alert(data.message || 'Error desconocido.');
            }
        })
        .catch(error => {
            alert('Hubo un problema: ' + error.message);
        });
}

// Función para crear un fuego artificial
function createFirework() {
    const firework = document.createElement("div");
    firework.classList.add("firework");
    firework.style.left = Math.random() * window.innerWidth + "px";
    firework.style.top = Math.random() * window.innerHeight + "px";
    firework.style.backgroundColor = getRandomColor();
    document.getElementById("fireworks").appendChild(firework);

    // Eliminar el fuego artificial después de la animación
    firework.addEventListener("animationend", function() {
        firework.remove();
    });
}

// Función para obtener un color aleatorio
function getRandomColor() {
    const colors = ["#ff0000", "#000000", "#ffffff", "#ffd700"];
    return colors[Math.floor(Math.random() * colors.length)];
}

// Función para reproducir el efecto de confeti
function playConfettiEffect() {
    for (let i = 0; i < 500; i++) {
        createFirework();
    }
}
</script>

<style>
/* Estilos para los fuegos artificiales */
#fireworks {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    pointer-events: none;
    overflow: hidden;
    z-index: 1000; /* Coloca el confeti por encima de otros elementos */
}

.firework {
    position: absolute;
    width: 6px;
    height: 6px;
    border-radius: 50%;
    animation: firework-animation 0.8s ease-out;
}

@keyframes firework-animation {
    from {
        opacity: 1;
        transform: translateY(0);
    }
    to {
        opacity: 0;
        transform: translateY(-150px);
    }
}
</style>