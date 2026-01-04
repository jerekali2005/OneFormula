<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Preguntas de Carreras</title>
    <link rel="stylesheet" href="preguntas.css" type="text/css">
</head>
<body>
    <header>
        <h1> QUIZ de Carreras </h1>
        <p>Juego de preguntas </p>
    </header>

    <form id="quizForm" action="procesar_respuestas.php" method="POST">
        <div class="container">
            <section id="p0" >
                <h3> 1- ¿Qué carrera de Fórmula 1 es conocida por ser la primera de la temporada? </h3>
                <label>
                    <input type="radio" value="1" name="p0" onclick="respuesta(0,this)"> Gran Premio de Australia       <!--Correcta -->
                </label>
                <label>
                    <input type="radio" value="2" name="p0" onclick="respuesta(0,this)"> Gran Premio de Italia
                </label>
                <label>
                    <input type="radio" value="3" name="p0" onclick="respuesta(0,this)"> Gran Premio de Mónaco
                </label>
            </section>

            <section id="p1" style="display:none;">
                <h3> 2- ¿En qué Gran Premio se produjo el famoso "Crashgate" en 2008? </h3>
                <label>
                    <input type="radio" value="1" name="p1" onclick="respuesta(1,this)"> Gran Premio de Singapur        <!--Correcta -->
                </label>
                <label>
                    <input type="radio" value="2" name="p1" onclick="respuesta(0,this)"> Gran Premio de Italia
                </label>
                <label>
                    <input type="radio" value="3" name="p1" onclick="respuesta(0,this)"> Gran Premio de Abu Dhabi
                </label>
            </section>

            <section id="p2" style="display:none;">
                <h3> 3- ¿Qué carrera fue famosa por la disputa entre Lewis Hamilton y Felipe Massa en 2008? </h3>
                <label>
                    <input type="radio" value="1" name="p2" onclick="respuesta(0,this)"> Gran Premio de España
                </label>
                <label>
                    <input type="radio" value="2" name="p2" onclick="respuesta(2,this)"> Gran Premio de Brasil          <!--Correcta -->
                </label>
                <label>
                    <input type="radio" value="3" name="p2" onclick="respuesta(0,this)"> Gran Premio de Alemania
                </label>
            </section>

            <section id="p3" style="display:none;">
                <h3> 4- ¿Qué carrera es conocida por su famoso accidente en la primera vuelta del Gran Premio de 1994? </h3>
                <label>
                    <input type="radio" value="1" name="p3" onclick="respuesta(0,this)"> Gran Premio de Mónaco
                </label>
                <label>
                    <input type="radio" value="2" name="p3"  onclick="respuesta(3,this)"> Gran Premio de San Marino      <!--Correcta -->
                </label>
                <label>
                    <input type="radio" value="3" name="p3" onclick="respuesta(0,this)"> Gran Premio de Francia
                </label>
            </section>

            <section id="p4" style="display:none;">
                <h3> 5- ¿Qué Gran Premio es conocido por su pista de alta velocidad en el circuito de Daytona? </h3>
                <label>
                    <input type="radio" value="1" name="p4" onclick="respuesta(0,this)" > Gran Premio de Estados Unidos
                </label>
                <label>
                    <input type="radio" value="2" name="p4" onclick="respuesta(0,this)"> Gran Premio de México
                </label>
                <label>
                    <input type="radio" value="3" name="p4" onclick="respuesta(4,this)"> Gran Premio de Brasil          <!--Correcta -->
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

