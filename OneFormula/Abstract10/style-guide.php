<?php include '../session_start.php'; ?>

<!DOCTYPE html>
<!--[if IE 8 ]><html class="no-js oldie ie8" lang="en"> <![endif]-->
<!--[if IE 9 ]><html class="no-js oldie ie9" lang="en"> <![endif]-->
<!--[if (gte IE 9)|!(IE)]><!--><html class="no-js" lang="en"> <!--<![endif]-->
<head>

   <!--- basic page needs
   ================================================== -->
   <meta charset="utf-8">
	<title>Style Guide - Abstract</title>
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
    <link rel="stylesheet" href="../Abstract10/css/stylecircuitos.css">

   <!-- script
   ================================================== -->
	<script src="js/modernizr.js"></script>
	<script src="js/pace.min.js"></script>

   <!-- favicons
	================================================== -->
	<link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
	<link rel="icon" href="favicon.ico" type="image/x-icon">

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
				 <li><a href="Carreras/index.php" title="">En Vivo</a></li>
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

   
   <!-- content
   ================================================== -->  
   
<section class="hero-section">
	<div class="card-grid">
	  <a class="card" href="#">
		<div class="card__background" style="background-image: url('../Abstract10/images/icon-location.png')"></div>
		<div class="card__content">
		  <p class="card__category">Grand Prix Barein</p>
		  <h3 class="card__heading">Circuito Internacional de Baréin</h3>
		</div>
	  </a>
	  <a class="card" href="#">
		<div class="card__background" style="background-image: url('../Circuitos/2.jpg')"></div>
		<div class="card__content">
		  <p class="card__category">Grand Prix Arabia Saudita</p>
		  <h3 class="card__heading">Jeddah Corniche Circuit</h3>
		</div>
	  </a>
	  <a class="card" href="#">
		<div class="card__background" style="background-image: url('../Circuitos/3.jpg')"></div>
		<div class="card__content">
		  <p class="card__category">Grand Prix Australia</p>
		  <h3 class="card__heading">Circuito de Albert Park</h3>
		</div>
	  </li>
	  <a class="card" href="#">
		<div class="card__background" style="background-image: url('../Circuitos/4.jpg')"></div>
		<div class="card__content">
		  <p class="card__category">Grand Prix Japon</p>
		  <h3 class="card__heading">Circuito de Suzuka</h3>
		</div>
	  </a>
	  <a class="card" href="#">
		  <div class="card__background" style="background-image: url('../Circuitos/1.jpg')"></div>
		  <div class="card__content">
			<p class="card__category">Grand Prix Barein</p>
			<h3 class="card__heading">Circuito Internacional de Baréin</h3>
		  </div>
		</a>
	<div>
  </section>


   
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