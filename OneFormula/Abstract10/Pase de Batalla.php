<!DOCTYPE html>
<!--[if IE 8 ]><html class="no-js oldie ie8" lang="en"> <![endif]-->
<!--[if IE 9 ]><html class="no-js oldie ie9" lang="en"> <![endif]-->
<!--[if (gte IE 9)|!(IE)]><!--><html class="no-js" lang="en"> <!--<![endif]-->
<head>

   <!--- basic page needs
   ================================================== -->
   <meta charset="utf-8">
	<title>Audio Format Post - Abstract</title>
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
        <link rel="stylesheet" href="css/pb.css">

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
</head>

<body id="top">

	
	<!-- header 
   ================================================== -->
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
					 <a href="item_shop.php" title="">Tienda</a>
					 
				 </li>
				 <li><a href="API/hub-carreras/hub.php" title="">En Vivo</a></li>
				 <li><a href="../minigame/MINSELECTOR.php" title="">Minijuegos</a></li>   	
				 <li><a href="contacto.php" title="">Perfil</a></li>		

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

   <!--     CONTENIDO -->
   <div class="battle-pass">
    <div class="tier">
      <h2>Nivel 1</h2>
      <img src="images/pb1.png" alt="Nivel 1 Image">
      <p>Reward: Insigna Box</p>
    </div>
    <div class="tier">
      <h2>Nivel 2</h2>
      <img src="images/Captura-removebg-preview.png" alt="Nivel 2 Image">
      <p>Reward: OneCoins x 200</p>
    </div>
    <div class="tier">
      <h2>Nivel 3</h2>
      <img src="images/pb3.png" alt="Nivel 3 Image">
      <p>Reward: Sticker Volante</p>
    </div>
    <div class="tier">
        <h2>Nivel 4</h2>
        <img src="images/Captura-removebg-preview.png" alt="Nivel 2 Image">
      <p>Reward: OneCoins x 200</p>
      </div>
      <div class="tier">
        <h2>Nivel 5</h2>
        <img src="images/images-removebg-preview.png" alt="Nivel 1 Image">
        <p>Reward: Skin</p>
      </div>
      <div class="tier">
        <h2>Nivel 6</h2>
        <img src="images/Captura-removebg-preview.png" alt="Nivel 2 Image">
      <p>Reward: OneCoins x 200</p>
      </div>
      <div class="tier">
        <h2>Nivel 7</h2>
        <img src="images/leclerc.png" alt="Nivel 1 Image">
        <p>Reward: Skin</p>
      </div>
      <div class="tier">
        <h2>Nivel 8</h2>
        <img src="images/Captura-removebg-preview.png" alt="Nivel 2 Image">
      <p>Reward: OneCoins x 200</p>
      </div>
      <div class="tier">
        <h2>Nivel 9</h2>
        <img src="images/518JSBK45jS._AC_SL1000_-removebg-preview.png" alt="Nivel 1 Image">
        <p>Reward: Skin</p>
      </div>
      <div class="tier">
        <h2>Nivel 10</h2>
        <img src="images/pb10.jpg" alt="Nivel 1 Image">
        <p>Reward: Casco Ayrton Senna</p>
      </div>
    <!-- Add more tiers as needed -->
  </div>
  <br>
  <div class="purchase">
    <button id="purchase-btn">Comprar Battle Pass x 950</button><li class="OneCoins">
        
        <a  title="FormulaCoins">
            <img src="images/232323-removebg-preview2.png" alt="OneCoins" class="coin-icon"> FormulaCoins disponible :  1000
        </a>
      </li>
  </div>


  <div id="fireworks"></div> <!-- Contenedor de los fuegos artificiales -->


  <p id="coins-info">Monedas disponibles: <span id="coins">Cargando...</span></p>

<script>
// Petición AJAX para obtener las monedas del usuario
var xhr = new XMLHttpRequest();
xhr.open("GET", "get_coins.php", true);
xhr.onload = function() {
    if (xhr.status == 200) {
        document.getElementById("coins").textContent = xhr.responseText; // Actualizar el número de monedas
    }
};
xhr.send();
</script>

  <script src="js/BattlePass.js"></script>

   <!-- footer
   ================================================== -->
   <footer>

   	<div class="footer-main">

   		<div class="row">  

	      	<div class="col-four tab-full mob-full footer-info">            

	            <h4>About Our Site</h4>

	               <p>
		          	Lorem ipsum Ut velit dolor Ut labore id fugiat in ut fugiat nostrud qui in dolore commodo eu magna Duis cillum dolor officia esse mollit proident Excepteur exercitation nulla. Lorem ipsum In reprehenderit commodo aliqua irure labore.
		          	</p>

		      </div> <!-- end footer-info -->

	      	<div class="col-two tab-1-3 mob-1-2 site-links">

	      		<h4>Site Links</h4>

	      		<ul>
	      			<li><a href="#">About Us</a></li>
						<li><a href="#">Blog</a></li>
						<li><a href="#">FAQ</a></li>
						<li><a href="#">Terms</a></li>
						<li><a href="#">Privacy Policy</a></li>
					</ul>

	      	</div> <!-- end site-links -->  

	      	<div class="col-two tab-1-3 mob-1-2 social-links">

	      		<h4>Social</h4>

	      		<ul>
	      			<li><a href="#">Twitter</a></li>
						<li><a href="#">Facebook</a></li>
						<li><a href="#">Dribbble</a></li>
						<li><a href="#">Google+</a></li>
						<li><a href="#">Instagram</a></li>
					</ul>
	      	           	
	      	</div> <!-- end social links --> 

	      	<div class="col-four tab-1-3 mob-full footer-subscribe">

	      		<h4>Subscribe</h4>

	      		<p>Keep yourself updated. Subscribe to our newsletter.</p>

	      		<div class="subscribe-form">
	      	
	      			<form id="mc-form" class="group" novalidate="true">

							<input type="email" value="" name="dEmail" class="email" id="mc-email" placeholder="Type &amp; press enter" required=""> 
	   		
			   			<input type="submit" name="subscribe" >
		   	
		   				<label for="mc-email" class="subscribe-message"></label>
			
						</form>

	      		</div>	      		
	      	           	
	      	</div> <!-- end subscribe -->         

	      </div> <!-- end row -->

   	</div> <!-- end footer-main -->

      <div class="footer-bottom">
      	<div class="row">

      		<div class="col-twelve">
	      		<div class="copyright">
		         	<span>© Copyright Abstract 2016</span> 
		         	<span>Diseñado Por <a href="http://www.styleshout.com/">styleshout</a></span>		         	
		         </div>

		         <div id="go-top">
		            <a class="smoothscroll" title="Back to Top" href="#top"><i class="icon icon-arrow-up"></i></a>
		         </div>         
	      	</div>

      	</div> 
      </div> <!-- end footer-bottom -->  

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