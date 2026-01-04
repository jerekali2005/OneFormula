

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Preguntas de Pilotos</title>
    <link rel="stylesheet" href="preguntas.css" type="text/css">
</head>
<body>
    <header>
        <h1> QUIZ de Pilotos </h1>
        <p>Juego de preguntas </p>
    </header>

    
<form id="quizForm" action="procesar_respuestas.php" method="POST">
    <div class="container">

        <section id="p0" >
            <h3> 1- ¿Qué piloto ganó el Campeonato Mundial de Fórmula 1 en 2021? </h3>
            <label>
                <input type="radio" value="1" name="p0" onclick="respuesta(0,this)">  Max Verstappen  <!--Correcta -->
            </label>    

            <label>
                <input type="radio" value="2" name="p0" onclick="respuesta(0,this)"> Fernando Alonso
            </label>

            <label>
                <input type="radio" value="3" name="p0" onclick="respuesta(0,this)"> Lewis Hamilton
            </label>
        </section>

        <section id="p1" style="display:none;">
            <h3> 2- ¿Quién es conocido como el "Rey de Mónaco" por sus múltiples victorias en ese circuito?</h3>
            <label>
                <input type="radio" value="1" name="p1" onclick="respuesta(1,this)"> Ayrton Senna   <!--Correcta -->
            </label>

            <label>
                <input type="radio" value="2" name="p1" onclick="respuesta(0,this)" > Juan Manuel Fangio
            </label>

            <label>
                <input type="radio" value="3" name="p1" onclick="respuesta(0,this)"> Alain Prost
            </label>
        </section>

        <section id="p2" style="display:none;">
            <h3> 3- ¿Qué piloto tiene el récord de más victorias en Grandes Premios de Fórmula 1? </h3>
            <label>
                <input type="radio" value="1" name="p2" onclick="respuesta(2,this)"> Lewis Hamilton <!--Correcta -->
            </label>

            <label>
                <input type="radio" value="2" name="p2" onclick="respuesta(0,this)"> Ayrton Senna
            </label>

            <label>
                <input type="radio" value="3" name="p2" onclick="respuesta(0,this)"> Sebastian Vettel
            </label>
        </section>

        <section id="p3" style="display:none;">
            <h3> 4- ¿Qué piloto ganó su primer campeonato mundial en 2016 con la escudería Mercedes? </h3>
            <label>
                <input type="radio" value="1" name="p3" onclick="respuesta(3,this)"> Nico Rosberg   <!--Correcta -->
            </label>

            <label>
                <input type="radio" value="2" name="p3" onclick="respuesta(0,this)"> Daniel Ricciardo
            </label>

            <label>
                <input type="radio" value="3" name="p3" onclick="respuesta(0,this)"> Kimi Räikkönen
            </label>
        </section>

        <section id="p4" style="display:none;">
            <h3> 5- ¿Qué piloto fue el primero en ganar el campeonato con un auto de la escudería Red Bull Racing? </h3>
            <label>
                <input type="radio" value="1" name="p4" onclick="respuesta(0,this)"> Mark Webber
            </label>

            <label>
                <input type="radio" value="2" name="p4" onclick="respuesta(0,this)"> Max Verstappen
            </label>

            <label>
                <input type="radio" value="3" name="p4" onclick="respuesta(4,this)"> Sebastian Vettel   <!--Correcta -->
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