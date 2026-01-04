<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ruleta_Selectora</title>
    <link rel="stylesheet" href="index.css" type="text/css">
</head>
<body style="background: url('../menu/test_marvel.webp') no-repeat; background-size: cover;">
    <div class="main-container">
        <!-- Contenedor de la ruleta y el botón de girar -->
        <div class="right-side">
            <form method="post">
                <button id="spin" name="spin">Girar</button>
            </form>
            
            <div class="container">  
                <div class="one">1</div>
                <div class="two">2</div>
                <div class="three">3</div>
                <div class="four">4</div>
                <div class="five">5</div>
                <div class="six">6</div>
                <div class="seven">7</div>
                <div class="eight">8</div>
            </div>
        </div>

        <!-- Botón de regresar en el lado derecho -->
        <div class="left-side">
            <button class="b5"><a href="../menu/battle.php">Regresar</a></button>
        </div>
    </div>

    <div id="modal" class="modal hidden">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2>Selecciona una categoría</h2>
            <ul>
                <li><a href="preguntasCA.php">Carreras</a></li>
                <li><a href="preguntasHIS.php">Historia</a></li>
                <li><a href="preguntasPI.php">Pilotos</a></li>
                <li><a href="preguntasAuto.php">Autos</a></li>
                <li><a href="preguntasES.php">Escuderia</a></li>
                <li><a href="preguntasCI.php">Circuitos</a></li>
            </ul>
        </div>
    </div>

    <script src="main.js"></script>
</body>
</html>

