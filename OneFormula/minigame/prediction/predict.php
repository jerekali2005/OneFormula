<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>OneFormula - Predicción de F1</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h1>Predice el Ganador de la Carrera de F1</h1>
  
  <form id="predictionForm">
    <label class="1" for="piloto">Selecciona tu piloto:</label>
    <select class="1" id="piloto" name="piloto">
      <!-- Las opciones se generan dinámicamente con las cuotas -->
    </select>

    <button class="boton" type="submit">Enviar Predicción</button>
  </form>

  <div id="resultado"></div>

	<link rel="stylesheet" href="style.css">
	<div class="logos">
		<div class="logos-slide">
      <img src="logos/descarga.png">
		  <img src="logos/f1.png" />
		  <img src="logos/mercedes.png" />
		  <img src="logos/redbull.webp" />
		  <img src="logos/mclaren.webp" />
		  <img src="logos/haas.png" />
		  <img src="logos/Ferrari_allmode.png" />
		  <img src="logos/alpine.png" />
		  <img src="logos/alpha.webp" />
		</div>
	  </div>
  

	  <script>
		var copy = document.querySelector(".logos-slide").cloneNode(true);
		document.querySelector(".logos").appendChild(copy);
	  </script>

   <div id="preloader"> 
    	<div id="loader"></div>
   </div> 


  <script src="script.js"></script>
</body>
</html>
