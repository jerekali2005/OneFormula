

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Preguntas de Historia</title>
    <link rel="stylesheet" href="preguntas.css" type="text/css">
</head>
<body>
    <header>
        <h1> QUIZ de Historia </h1>
        <p>Juego de preguntas </p>
    </header>

<form id="quizForm" action="procesar_respuestas.php" method="POST">
            <div class="container">
                
            <section id="p0">
                <h3> 1- ¿En qué año se celebró la primera temporada del Campeonato Mundial de Fórmula 1?</h3>
                <label>
                    <input type="radio" value="1" name="p0" onclick="respuesta(0,this)"> 1950       <!--Correcta -->
                </label>

                <label>
                    <input type="radio" value="2" name="p0" onclick="respuesta(0,this)"> 1955
                </label>

                <label>
                    <input type="radio" value="3" name="p0" onclick="respuesta(0,this)"> 1970
                </label>
            </section>

            <section id="p1" style="display:none;">
                <h3> 2- ¿Quién fue el primer campeón del mundo de Fórmula 1? </h3>
                <label>
                    <input type="radio" value="1" name="p1" onclick="respuesta(0,this)"> Juan Manuel Fangio
                </label>

                <label>
                    <input type="radio" value="2" name="p1" onclick="respuesta(0,this)"> Michael Schumacher
                </label>

                <label>
                    <input type="radio" value="3" name="p1" onclick="respuesta(1,this)"> Giuseppe Farina        <!--Correcta -->
                </label>
            </section>

            <section id="p2" style="display:none;">
                <h3> 3- ¿En qué año se introdujo el sistema de clasificación por vueltas en la Fórmula 1? </h3>
                <label>
                    <input type="radio" value="1" name="p2" onclick="respuesta(2,this)"> 2006               <!--Correcta -->
                </label>

                <label>
                    <input type="radio" value="2" name="p2" onclick="respuesta(0,this)"> 2014
                </label>

                <label>
                    <input type="radio" value="3" name="p2" onclick="respuesta(0,this)"> 2018
                </label>
            </section>

            <section id="p3" style="display:none;">
                <h3> 4- ¿Qué famoso piloto ganó cinco títulos consecutivos de 2000 a 2004? </h3>
                <label>
                    <input type="radio" value="1" name="p3" onclick="respuesta(0,this)"> Lewis Hamilton
                </label>

                <label>
                    <input type="radio" value="2" name="p3" onclick="respuesta(3,this)"> Sebastian Vettel      <!--Correcta -->
                </label>

                <label>
                    <input type="radio" value="3" name="p3" onclick="respuesta(0,this)"> Nelson Piquet
                </label>
            </section>

            <section id="p4" style="display:none;">
                <h3> 5- ¿Qué innovador piloto fue conocido por sus contribuciones al desarrollo del "ala" en los años 60? </h3>
                <label>
                    <input type="radio" value="1" name="p4" onclick="respuesta(0,this)"> Graham Hill
                </label>

                <label>
                    <input type="radio" value="2" name="p4" onclick="respuesta(0,this)"> Jim Clark
                </label>

                <label>
                    <input type="radio" value="3" name="p4" onclick="respuesta(4,this)"> Lotus              <!--Correcta -->
                </label>
            </section>

            <button type="button" id="btn-siguiente" onclick="mostrarSiguiente()">Siguiente</button>
            <button type="submit" id="btn-corregir" style="display:none;">CORREGIR</button>
            <script src="script.js"></script>
        <h2>Cantidad acertadas: <span id="resultado"></span></h2>
    </div>   
</form>
    

</body>
</html>