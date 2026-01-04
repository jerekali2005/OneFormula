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
        <p>Juego de preguntas</p>
    </header>

    <form id="quizForm" action="procesar_respuestas.php" method="POST">
        <div class="container">
            <section id="p0">
                <h3> 1- ¿Cuál de estos circuitos es conocido por su famoso sector en Monte Carlo? </h3>
                <label>
                    <input type="radio" value="1" name="p0" onclick="respuesta(0,this)"> Circuito de Mónaco          <!--Correcta -->
                </label>
                <label>
                    <input type="radio" value="2" name="p0" onclick="respuesta(0,this)"> Circuito de Monza
                </label>
                <label>
                    <input type="radio" value="3" name="p0" onclick="respuesta(0,this)"> Circuito de Spa-Francorchamps
                </label>
            </section>

            <section id="p1" style="display:none;">
                <h3> 2- ¿En qué circuito se celebra el Gran Premio de Gran Bretaña? </h3>
                <label>
                    <input type="radio" value="1" name="p1" onclick="respuesta(0,this)"> Circuito de Monza
                </label>
                <label>
                    <input type="radio" value="2" name="p1" onclick="respuesta(1,this)"> Circuito de Silverstone       <!--Correcta -->
                </label>
                <label>
                    <input type="radio" value="3" name="p1" onclick="respuesta(0,this)"> Circuito de Suzuka
                </label>
            </section>

            <section id="p2" style="display:none;">
                <h3> 3- ¿Qué circuito es famoso por su alta velocidad y la "Curva 130R"? </h3>
                <label>
                    <input type="radio" value="1" name="p2" onclick="respuesta(2,this)"> Circuito de Suzuka             <!--Correcta -->
                </label>
                <label>
                    <input type="radio" value="2" name="p2" onclick="respuesta(0,this)"> Circuito de Interlagos
                </label>
                <label>
                    <input type="radio" value="3" name="p2" onclick="respuesta(0,this)"> Circuito de Mónaco
                </label>
            </section>

            <section id="p3" style="display:none;">
                <h3> 4- ¿Qué circuito alberga el Gran Premio de Canadá?</h3>
                <label> 
                    <input type="radio" value="1" name="p3" onclick="respuesta(3,this)"> Circuito de Montreal          <!--Correcta -->
                </label>
                <label>
                    <input type="radio" value="2" name="p3" onclick="respuesta(0,this)"> Circuito de Toronto
                </label>
                <label>
                    <input type="radio" value="3" name="p3" onclick="respuesta(0,this)"> Circuito de Edmonton
                </label>
            </section>

            <section id="p4" style="display:none;">
                <h3> 5- ¿Qué circuito es conocido por su famoso "S" de Senna?</h3>
                <label>
                    <input type="radio" value="1" name="p4" onclick="respuesta(0,this)"> Circuito de Abu Dhabi
                </label>
                <label>
                    <input type="radio" value="2" name="p4" onclick="respuesta(4,this)"> Circuito de Interlagos         <!--Correcta -->
                </label>
                <label>
                    <input type="radio" value="3" name="p4" onclick="respuesta(0,this)"> Circuito de Mónaco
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