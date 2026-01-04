

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Preguntas de Autos</title>
    <link rel="stylesheet" href="preguntas.css" type="text/css">
</head>
<body>
    <header>
        <h1> QUIZ de Autos</h1>
        <p>Juego de preguntas </p>
    </header>
    <form id="quizForm" action="procesar_respuestas.php" method="POST">
        <div class="container">
            
            <section id="p0">
                <h3> ¿Cuál de estos modelos de F1 fue famoso por sus innovaciones aerodinámicas en la temporada 2014?</h3>
                <label>
                    <input type="radio" value="1" name="p0" onclick="respuesta(0,this)"> Mercedes W05       <!--Correcta -->
                </label>

                <label>
                    <input type="radio" value="2" name="p0" onclick="respuesta(0,this)"> Ferrari SF71H
                </label>

                <label>
                    <input type="radio" value="3" name="p0" onclick="respuesta(0,this)"> McLaren MP4-25
                </label>
            </section>

            <section id="p1" style="display:none;">
                <h3> 2- ¿Qué modelo de Ferrari ganó el Campeonato de Pilotos en 2007 con Kimi Räikkönen? </h3>
                <label>
                    <input type="radio" value="1" name="p1" onclick="respuesta(0,this)"> Ferrari F2008
                </label>

                <label>
                    <input type="radio" value="2" name="p1" onclick="respuesta(0,this)"> Ferrari F310
                </label>

                <label>
                    <input type="radio" value="3" name="p1" onclick="respuesta(1,this)"> Ferrari F2007      <!--Correcta -->
                </label>
            </section>

            <section id="p2" style="display:none;">
                <h3> 3- ¿Qué auto fue el primero en utilizar el sistema de recuperación de energía (ERS) en la Fórmula 1? </h3>
                <label>
                    <input type="radio" value="1" name="p2" onclick="respuesta(0,this)"> Red Bull RB9
                </label>

                <label>
                    <input type="radio" value="2" name="p2" onclick="respuesta(0,this)"> McLaren MP4-27
                </label>

                <label>
                    <input type="radio" value="3" name="p2" onclick="respuesta(2,this)"> Mercedes W05       <!--Correcta -->
                </label>    
            </section>

            <section id="p3" style="display:none;">
                <h3> 4- ¿Qué modelo de la escudería Red Bull Racing dominó la temporada 2013? </h3>
                <label>
                    <input type="radio" value="1" name="p3" onclick="respuesta(3,this)"> RB9            <!--Correcta -->
                </label>

                <label>
                    <input type="radio" value="2" name="p3" onclick="respuesta(0,this)"> RB11
                </label>

                <label>
                    <input type="radio" value="3" name="p3" onclick="respuesta(0,this)"> RB8
                </label>
            </section>

            <section id="p4" style="display:none;">
                <h3> 5- ¿Qué auto de Fórmula 1 es conocido por su famoso diseño de "mullet" en la parte trasera?</h3>
                <label>
                    <input type="radio" value="1" name="p4" onclick="respuesta(0,this)"> McLaren MP4/4
                </label>

                <label>
                    <input type="radio" value="2" name="p4" onclick="respuesta(4,this)"> Lotus 72       <!--Correcta -->
                </label>

                <label>
                    <input type="radio" value="3" name="p4" onclick="respuesta(0,this)"> Williams FW14B 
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