
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Preguntas de Escuderias</title>
    <link rel="stylesheet" href="preguntas.css" type="text/css">
</head>
<body>
    <header>
        <h1> QUIZ de Escuderia </h1>
        <p>Juego de preguntas </p>
    </header>
    <form id="quizForm" action="procesar_respuestas.php" method="POST">
            <div class="container">

                <section id="p0">
                    <h3> 1- ¿Qué escudería ganó el Campeonato de Constructores en 2021? </h3>
                    <label>
                        <input type="radio" value="1" name="p0" onclick="respuesta(0,this)"> Mercedes
                    </label>

                    <label>
                        <input type="radio" value="2" name="p0" onclick="respuesta(0,this)"> Ferrari
                    </label>

                    <label>
                        <input type="radio" value="3" name="p0" onclick="respuesta(0,this)"> Red Bull Racing       <!--Correcta -->
                    </label>
                </section>

                <section id="p1" style="display:none;">
                    <h3> 2- ¿Cuál es el nombre de la escudería que se originó como un equipo de ingeniería en 2009? </h3>
                    <label>
                        <input type="radio" value="1" name="p1" onclick="respuesta(0,this)"> AlphaTauri
                    </label>

                    <label>
                        <input type="radio" value="2" name="p1" onclick="respuesta(0,this)"> Williams
                    </label>

                    <label>
                        <input type="radio" value="3" name="p1" onclick="respuesta(1,this)"> Brawn GP       <!--Correcta -->
                    </label>
                </section>

                <section id="p2" style="display:none;">
                    <h3> 3- ¿En qué año se fundó la escudería Ferrari? </h3>
                    <label>
                        <input type="radio" value="1" name="p2" onclick="respuesta(0,this)"> 1929
                    </label>

                    <label>
                        <input type="radio" value="2" name="p2" onclick="respuesta(2,this)"> 1947       <!--Correcta -->
                    </label>

                    <label>
                        <input type="radio" value="3" name="p2" onclick="respuesta(0,this)"> 1951
                    </label>
                </section>

                <section id="p3" style="display:none;">
                    <h3> 4- ¿Qué escudería tuvo el piloto Michael Schumacher durante su dominio en los años 2000? </h3>
                    <label>
                        <input type="radio" value="1" name="p3" onclick="respuesta(0,this)"> McLaren
                    </label>

                    <label>
                        <input type="radio" value="2" name="p3" onclick="respuesta(0,this)"> Mercedes
                    </label>

                    <label>
                        <input type="radio" value="3" name="p3" onclick="respuesta(3,this)"> Ferrari        <!--Correcta -->
                    </label>
                </section>

                <section id="p4" style="display:none;">
                    <h3> 5- ¿Qué escudería fue conocida anteriormente como "Toro Rosso" antes de cambiar su nombre? </h3>
                    <label>
                        <input type="radio" value="1" name="p4" onclick="respuesta(0,this)"> Sauber
                    </label>

                    <label>
                        <input type="radio" value="2" name="p4" onclick="respuesta(4,this)">  AlphaTauri    <!--Correcta -->
                    </label>

                    <label>
                        <input type="radio" value="3" name="p4" onclick="respuesta(0,this)"> Minardi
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