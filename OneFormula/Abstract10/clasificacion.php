<?php include '../session_start.php'; ?>

<!DOCTYPE html>
<!--[if IE 8 ]><html class="no-js oldie ie8" lang="en"> <![endif]-->
<!--[if IE 9 ]><html class="no-js oldie ie9" lang="en"> <![endif]-->
<!--[if (gte IE 9)|!(IE)]><!--><html class="no-js" lang="en"> <!--<![endif]-->
<head>

   <!--- basic page needs
   ================================================== -->
   <meta charset="utf-8">
	<title>Category Page - Abstract</title>
	<meta name="description" content="">  
	<meta name="author" content="">

   <!-- mobile specific metas
   ================================================== -->
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

 	<!-- CSS
   ================================================== -->
   <link rel="stylesheet" href="css/base.css">
   <link rel="stylesheet" href="css/vendor.css">  
   <link rel="stylesheet" href="css/main.css">
  <link rel="stylesheet" href="Competidores/styleclasificacion.css">

   <!-- script
   ================================================== -->
	<script src="js/modernizr.js"></script>
	<script src="js/pace.min.js"></script>

   <!-- favicons
	================================================== -->
	<link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
	<link rel="icon" href="favicon.ico" type="image/x-icon">


  <style>
	    .coin-icon {
    width: 45px;  /* Tamaño del icono */
    height: 45px;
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






</head>
    
<body id="top">
	<!-- header 
   ================================================== -->
   <header class="short-header">   

   	<div class="gradient-block"></div>	

   	<div class="row header-content">

   		<div class="logo">
	         <a href="index.php">Author</a>
	      </div>

	   	<nav id="main-nav-wrap">
				<ul class="main-navigation sf-menu">
					<li><a href="index.php" title="">Noticias</a></li>									
					<li class="has-children current">
						<a href="category.php" title="">Temporada</a>
						<ul class="sub-menu">
			            <li><a href="Competidores/Competidores.html">Pilotos</a></li>
			            <li><a href="category.php">Escuderia</a></li>
			            <li><a href="Circuitos/Barein.php">Circuitos</a></li>
			            <li><a href="clasificacion.php">Clasificacion</a></li>
						<li><a href="category.php">Calendario</a></li>
			         </ul>
					</li>
					<li class="has-children">
						<a href="item_shop.php" title="">Tienda</a>
					
					</li>
					<li><a href="API/hub-carreras/hub.php" title="">En Vivo</a></li>
					<li><a href="../minigame/menu/battle.php" title="">Minijuegos</a></li> 
					<li><a href="contacto.php" title="">Perfil</a></li>				
          <li><a href="../close.php" title="">cerrar session</a></li>						
				
        <li class="OneCoins">
          <a  title="">
            <img src="gifs/Moneda oro.gif" alt="OneCoins" class="coin-icon"> 1000
          </a>
          </li>
          <li class="OneCoins">
          <a  title="">
            <img src="gifs/Moneda Verde.gif" alt="FormulaCoins" class="coin-icon"> 1000
          </a>
          </li>
      </ul>
			</nav> <!-- end main-nav-wrap -->

			<div class="search-wrap">
				
				<form role="search" method="get" class="search-form" action="#">
					<label>
						<span class="hide-content">Search for:</span>
						<input type="search" class="search-field" placeholder="Type Your Keywords" value="" name="s" title="Search for:" autocomplete="off">
					</label>
					<input type="submit" class="search-submit" value="Search">
				</form>

				<a href="#" id="close-search" class="close-btn">Close</a>

			</div> <!-- end search wrap -->	

			<div class="triggers">
			
				<a class="menu-toggle" href="#"><span>Menu</span></a>
			</div> <!-- end triggers -->	
   		
   	</div>     		
   	
   </header> <!-- end header -->
    <table class="table-container">
      <tr class="table-content driver1">
        <td>
          <span class="position">1</span>
          <span class="driver-name">Max</span>
          <span class="driver-surname">Verstappen</span>
          <span class="team">Red Bull Racing</span>
        </td>
        <td>
          <span class="points">169 PTS</span
          ><i class="fas fa-chevron-right"></i>
        </td>
      </tr>
      <tr class="table-content driver2">
        <td>
          <span class="position">2</span>
          <span class="driver-name">Charles</span>
          <span class="driver-surname">Leclerc</span>
          <span class="team">Ferrari</span>
        </td>
        <td>
          <span class="points">138 PTS</span
          ><i class="fas fa-chevron-right"></i>
        </td>
      </tr>
      <tr class="table-content driver3">
        <td>
          <span class="position">3</span>
          <span class="driver-name">Lando</span>
          <span class="driver-surname">Norris</span>
          <span class="team">McLaren</span>
        </td>
        <td>
          <span class="points">113 PTS</span
          ><i class="fas fa-chevron-right"></i>
        </td>
      </tr>
      <tr class="table-content driver4">
        <td>
          <span class="position">4</span>
          <span class="driver-name">Carlos</span>
          <span class="driver-surname">Sainz</span>
          <span class="team">Ferrari</span>
        </td>
        <td>
          <span class="points">108 PTS</span><i class="fas fa-chevron-right"></i>
        </td>
      </tr>
      <tr class="table-content driver5">
        <td>
          <span class="position">5</span>
          <span class="driver-name">Sergio</span>
          <span class="driver-surname">Perez</span>
          <span class="team">Red Bull Racing</span>
        </td>
        <td>
          <span class="points">107 PTS</span><i class="fas fa-chevron-right"></i>
        </td>
      </tr>
      <tr class="table-content driver6">
        <td>
          <span class="position">6</span>
          <span class="driver-name">Oscar</span>
          <span class="driver-surname">Piastri</span>
          <span class="team">McLaren</span>
        </td>
        <td>
          <span class="points">71 PTS</span><i class="fas fa-chevron-right"></i>
        </td>
      </tr>
      <tr class="table-content driver7">
        <td>
          <span class="position">7</span>
          <span class="driver-name">George</span>
          <span class="driver-surname">Rusell</span>
          <span class="team">Mercedes</span>
        </td>
        <td>
          <span class="points">54 PTS</span><i class="fas fa-chevron-right"></i>
        </td>
      </tr>
      <tr class="table-content driver8">
        <td>
          <span class="position">8</span>
          <span class="driver-name">Lewis</span>
          <span class="driver-surname">Hamilton</span>
          <span class="team">Mercedes</span>
        </td>
        <td>
          <span class="points">42 PTS</span><i class="fas fa-chevron-right"></i>
        </td>
      </tr>
      <tr class="table-content driver9">
        <td>
          <span class="position">9</span>
          <span class="driver-name">Fernando</span>
          <span class="driver-surname">Alonso</span>
          <span class="team">Aston Martin</span>
        </td>
        <td>
          <span class="points">33 PTS</span><i class="fas fa-chevron-right"></i>
        </td>
      </tr>
      <tr class="table-content driver10">
        <td>
          <span class="position">10</span>
          <span class="driver-name">Yuki</span>
          <span class="driver-surname">Tsunoda</span>
          <span class="team">Alpha Tauri</span>
        </td>
        <td>
          <span class="points">19 PTS</span><i class="fas fa-chevron-right"></i>
        </td>
      </tr>

      <tr class="table-content driver11">
        <td>
          <span class="position">11</span>
          <span class="driver-name">Lance</span>
          <span class="driver-surname">Stroll</span>
          <span class="team">Aston Martin</span>
        </td>
        <td>
          <span class="points">11 PTS</span><i class="fas fa-chevron-right"></i>
        </td>
      </tr>

      <tr class="table-content driver12">
        <td>
          <span class="position">12</span>
          <span class="driver-name">Oliver</span>
          <span class="driver-surname">Bearman</span>
          <span class="team">Ferrari</span>
        </td>
        <td>
          <span class="points">6 PTS</span><i class="fas fa-chevron-right"></i>
        </td>
      </tr>

      <tr class="table-content driver13">
        <td>
          <span class="position">13</span>
          <span class="driver-name">Niko</span>
          <span class="driver-surname">Hulkenberg</span>
          <span class="team">Haas</span>
        </td>
        <td>
          <span class="points">6 PTS</span><i class="fas fa-chevron-right"></i>
        </td>
      </tr>

      <tr class="table-content driver14">
        <td>
          <span class="position">14</span>
          <span class="driver-name">Daniel</span>
          <span class="driver-surname">Ricciardo</span>
          <span class="team">Alpha Tauri</span>
        </td>
        <td>
          <span class="points">5 PTS</span><i class="fas fa-chevron-right"></i>
        </td>
      </tr>

      <tr class="table-content driver15">
        <td>
          <span class="position">15</span>
          <span class="driver-name">Alexander</span>
          <span class="driver-surname">Albon</span>
          <span class="team">Williams</span>
        </td>
        <td>
          <span class="points">2 PTS</span><i class="fas fa-chevron-right"></i>
        </td>
      </tr>

      <tr class="table-content driver16">
        <td>
          <span class="position">16</span>
          <span class="driver-name">Esteban</span>
          <span class="driver-surname">Ocon</span>
          <span class="team">Alpine</span>
        </td>
        <td>
          <span class="points">1 PTS</span><i class="fas fa-chevron-right"></i>
        </td>
      </tr>

      <tr class="table-content driver17">
        <td>
          <span class="position">17</span>
          <span class="driver-name">Kevin</span>
          <span class="driver-surname">Magnussen</span>
          <span class="team">Haas</span>
        </td>
        <td>
          <span class="points">1 PTS</span><i class="fas fa-chevron-right"></i>
        </td>
      </tr>

      <tr class="table-content driver18">
        <td>
          <span class="position">18</span>
          <span class="driver-name">Pierre</span>
          <span class="driver-surname">Gasly</span>
          <span class="team">Alpine</span>
        </td>
        <td>
          <span class="points">1 PTS</span><i class="fas fa-chevron-right"></i>
        </td>
      </tr>

      <tr class="table-content driver19">
        <td>
          <span class="position">19</span>
          <span class="driver-name">Zhou</span>
          <span class="driver-surname">Guanyu</span>
          <span class="team">Kick</span>
        </td>
        <td>
          <span class="points">0 PTS</span><i class="fas fa-chevron-right"></i>
        </td>
      </tr>

      <tr class="table-content driver20">
        <td>
          <span class="position">20</span>
          <span class="driver-name">Valtteri </span>
          <span class="driver-surname">Bottas</span>
          <span class="team">Kick</span>
        </td>
        <td>
          <span class="points">0 PTS</span><i class="fas fa-chevron-right"></i>
        </td>
      </tr>

      <tr class="table-content driver21">
        <td>
          <span class="position">21</span>
          <span class="driver-name">Logan  </span>
          <span class="driver-surname">Sargeant</span>
          <span class="team">Williams</span>
        </td>
        <td>
          <span class="points">0 PTS</span><i class="fas fa-chevron-right"></i>
        </td>
      </tr>

    </table>
    <!-- footer
   ================================================== -->
   <footer>
    <link rel="stylesheet" href="css/ruleta.css">
    <div class="logos">
      <div class="logos-slide">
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
     </footer>  
  

  <div id="preloader"> 
     <div id="loader"></div>
  </div> 

  <!-- Java Script
  ================================================== --> 
  <script src="js/jquery-2.1.3.min.js"></script>
  <script src="js/plugins.js"></script>
  <script src="js/main.js"></script>

</body>

</html>
