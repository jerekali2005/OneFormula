<?php
session_start();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selecciona un modo de juego</title>
    <link rel="stylesheet" href="lobbystyle.css" type="text/css">
</head>
<body>

<button class="Store"><a href="../Abstract10/item_shop.php">Tienda</a></button>

<div class="container">
    <div class="option" id="option1" onclick="selectOption('Race/apuesta.php');">
        <div class="overlay"></div>
        <div class="play_button">Jugar</div>
    </div>
    <div class="option" id="option2" onclick="selectOption('preguntados/index.php');">
        <div class="overlay"></div>
        <div class="play_button">Jugar</div>
    </div>
</div>

<script>
    // Función para activar la animación inicial
    window.onload = function() {
        document.querySelector('.container').classList.add('loaded');
    }

    // Función para manejar la selección de una opción
    function selectOption(url) {
        // Añade clase de cierre
        document.querySelector('.container').classList.add('closing');
        
        // Espera a que termine la animación antes de redirigir
        setTimeout(function() {
            window.location.href = url;
        }, 1000); // Asegúrate de que este tiempo coincida con la duración de la animación
    }
</script>

</body>
</html>
