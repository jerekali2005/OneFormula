<?php include '../../session_start.php'; ?>

<!DOCTYPE html>
<!--[if IE 8 ]><html class="no-js oldie ie8" lang="en"> <![endif]-->
<!--[if IE 9 ]><html class="no-js oldie ie9" lang="en"> <![endif]-->
<!--[if (gte IE 9)|!(IE)]><!--><html class="no-js" lang="en"> <!--<![endif]-->
<head>

   <!--- basic page needs
   ================================================== -->
   <meta charset="utf-8">
	<title>Abstract</title>
	<meta name="description" content="">  
	<meta name="author" content="">

   <!-- mobile specific metas
   ================================================== -->
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

 	<!-- CSS
   ================================================== -->
   <link rel="stylesheet" href="../css/base.css">
<link rel="stylesheet" href="../css/vendor.css">  
<link rel="stylesheet" href="../css/main.css">
<link rel="stylesheet" href="../Carreras/style.css"> <!-- Asegúrate de incluir tu archivo CSS principal aquí -->
<link rel="stylesheet" href="style.css"> <!-- Incluye tu archivo de estilos donde agregaste el estilo para el primer lugar -->


   <!-- script
   ================================================== -->
	<script src="js/modernizr.js"></script>
	<script src="js/pace.min.js"></script>

   <!-- favicons
	================================================== -->
	<link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
	<link rel="icon" href="favicon.ico" type="image/x-icon">

</head>

<style>
	  .coin-icon {
    width: 40px;  /* Tamaño del icono */
    height: 40px;
    margin-right: 10px; /* Espacio entre el icono y el número */
    display: inline-block; /* Asegura que el ícono esté alineado horizontalmente */
    vertical-align: middle; /* Alineación vertical */
  }
  
  .OneCoins {
    font-size: 16px; /* Tamaño del número de monedas */
    font-weight: bold;
    color: rgb(254, 254, 255); /* Cambiar color del número según preferencia */
  }
  </style>

<body id="top">

	<header class="short-header">   

		<div class="gradient-block"></div>	
 
		<div class="row header-content">
 
			<div class="logo">
			  <a href="../index.php">Author</a>
		   </div>
 
			<nav id="main-nav-wrap">
				 <ul class="main-navigation sf-menu">
					 <li class="current"><a href="index.php" title="">Noticias</a></li>									
					 <li class="has-children current">
						 <a href="../category.php" title="">Temporada</a>
						 <ul class="sub-menu">
						 <li><a href="Competidores/Competidores.php">Pilotos</a></li>
						 <li><a href="category.php">Escuderia</a></li>
						 <li><a href="Circuitos/Barein.php">Circuitos</a></li>
						 <li><a href="clasificacion.php">Clasificacion</a></li>
						 <li><a href="indexCarreras.php">Calendario</a></li>
					  </ul>
					 </li>
					 <li class="has-children">
						 <a href="../item_shop.php" title="">Tienda</a>
						 
					 </li>
					 <li><a href="API/hub-carreras/hub.php" title="">En Vivo</a></li>
					 <li><a href="../../minigame/menu/battle.php" title="">Minijuegos</a></li> 	
					 <li><a href="../contacto.php" title="">Perfil</a></li>		
 
					 <li class="OneCoins">
					<a title="">
						<img src="gifs/Moneda oro.gif" alt="OneCoins" class="coin-icon"> <?php echo $coin; ?>
					</a>
				</li>
				<li class="OneCoins">
					<a title="">
						<img src="gifs/Moneda Verde.gif" alt="FormulaCoins" class="coin-icon"> <?php echo $formucoin; ?>
					</a>
				</li>
				 </ul>
 
 
			 </nav> <!-- end main-nav-wrap -->
 
			 
		</div>     		
		
	</header> <!-- end header -->

   <body>
    <h1>Resultados en Vivo de la Carrera de F1</h1>
    
    <div id="race-selector">
        <label for="race">Selecciona una carrera:</label>
        <select id="race">
            <option value="">Selecciona una carrera</option>
        </select>
    </div>
    
    <!-- Menú desplegable para Resultados de la Carrera -->
    <div id="race-results">
        <h2 class="collapsible">Resultados de la Carrera</h2>
        <ul id="results-list"></ul>
    </div>
    
    <!-- Menú desplegable para Clasificación -->
    <div id="qualifying-results">
        <h2 class="collapsible">Clasificación</h2>
        <ul id="qualifying-list"></ul>
    </div>
    
    <script src="index.js"></script>
</body>
</html>
