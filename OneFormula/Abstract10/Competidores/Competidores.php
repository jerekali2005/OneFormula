<?php include '../../session_start.php'; ?>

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
   <link rel="stylesheet" href="../css/base.css">
   <link rel="stylesheet" href="../css/vendor.css">  
   <link rel="stylesheet" href="../css/main.css">
    
  <link rel="stylesheet" href="stylecompetidores.css">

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
					<li class="current"><a href="../index.php" title="">Noticias</a></li>									
					<li class="has-children current">
						<a  title="">Temporada</a>
						<ul class="sub-menu">
			            <li><a href="Competidores/Competidores.php">Pilotos</a></li>
			            <li><a href="Circuitos/Barein.php">Circuitos</a></li>
			            <li><a href="clasificacion.php">Clasificacion</a></li>
						      
			         </ul>
					</li>
					<li class="has-children">
						<a href="../item_shop.php" title="">Tienda</a>
						
					</li>
					<li><a href="../API/hub-carreras/hub.php" title="">En Vivo</a></li>
					<li><a href="../../minigame/menu/battle.php" title="">Minijuegos</a></li> 	
					<li><a href="../contacto.php" title="">Perfil</a></li>		
          <li><a href="../../close.php" title="">cerrar session</a></li>	

					<li class="OneCoins">
					<a title="">
						<img src="../gifs/Moneda oro.gif" alt="OneCoins" class="coin-icon"> <?php echo $coin; ?>
					</a>
				</li>
				<li class="OneCoins">
					<a title="">
						<img src="../gifs/Moneda Verde.gif" alt="FormulaCoins" class="coin-icon"> <?php echo $formucoin; ?>
					</a>
				</li>
				</ul>

        


			</nav> <!-- end main-nav-wrap -->

			
   	</div>     		
   	
   </header> <!-- end header -->

<body id="top">
    <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700" rel="stylesheet">
    
   
    <section class="hero-section">
      <div class="card-grid">
        <a class="card" href="#">
          <div class="card__background" style="background-image: url('../Competidores/competidores/verstappen.avif')"></div>
          <div class="card__content">
            <p class="card__category">Red Bull Racing</p>
            <h3 class="card__heading">Max Verstappen </h3>
            <h4 class="card__heading">1</h4>
          </div>
        </a>
        <a class="card" href="#">
          <div class="card__background" style="background-image: url('../Competidores/competidores/perez.avif')"></div>
          <div class="card__content">
            <p class="card__category">Red Bull Racing</p>
            <h3 class="card__heading">Sergio "Checo" Perez</h3>
            <h4 class="card__heading">11</h4>
          </div>
        </a>
        <a class="card" href="#">
          <div class="card__background" style="background-image: url('../Competidores/competidores/russell.avif')"></div>
          <div class="card__content">
            <p class="card__category">Mercedes </p>
            <h3 class="card__heading">George Russell </h3>
            <h4 class="card__heading">63</h4>
          </div>
        </li>
        <a class="card" href="#">
          <div class="card__background" style="background-image: url('../Competidores/competidores/hamilton.avif')"></div>
          <div class="card__content">
            <p class="card__category">Mercedes</p>
            <h3 class="card__heading">Lewis Hamilton</h3>
            <h4 class="card__heading">44</h4>
          </div>
        </a>
        
        <a class="card" href="#">
          <div class="card__background" style="background-image: url('../Competidores/competidores/norris.avif')"></div>
          <div class="card__content">
            <p class="card__category">McLaren</p>
            <h3 class="card__heading">Lando Norris</h3>
            <h4 class="card__heading">4</h4>
          </div>
        </a>
        
        <a class="card" href="#">
          <div class="card__background" style="background-image: url('../Competidores/competidores/piastri.avif')"></div>
          <div class="card__content">
            <p class="card__category">McLaren</p>
            <h3 class="card__heading">Oscar Piastri</h3>
            <h4 class="card__heading">81</h4>
          </div>
        </a>

        <a class="card" href="#">
          <div class="card__background" style="background-image: url('../Competidores/competidores/sainz.avif')"></div>
          <div class="card__content">
            <p class="card__category">Ferrari</p>
            <h3 class="card__heading">Carlos Sainz</h3>
            <h4 class="card__heading">55</h4>
          </div>
        </a>

        <a class="card" href="#">
          <div class="card__background" style="background-image: url('../Competidores/competidores/leclerc.avif')"></div>
          <div class="card__content">
            <p class="card__category">Ferrari</p>
            <h3 class="card__heading">Charles Leclerc</h3>
            <h4 class="card__heading">16</h4>
          </div>
        </a>

        <a class="card" href="#">
          <div class="card__background" style="background-image: url('../Competidores/competidores/alonso.jpg.img.1536.high.avif')"></div>
          <div class="card__content">
            <p class="card__category">Aston Martin</p>
            <h3 class="card__heading">Fernando Alonso</h3>
            <h4 class="card__heading">14</h4>
          </div>
        </a>

        <a class="card" href="#">
          <div class="card__background" style="background-image: url('../Competidores/competidores/stroll.jpg.img.1536.high.avif')"></div>
          <div class="card__content">
            <p class="card__category">Aston Martin</p>
            <h3 class="card__heading">Lance Stroll</h3>
            <h4 class="card__heading">18</h4>
          </div>
        </a>

        <a class="card" href="#">
          <div class="card__background" style="background-image: url('../Competidores/competidores/tsunoda.avif')"></div>
          <div class="card__content">
            <p class="card__category">Alpha Tauri RB</p>
            <h3 class="card__heading">Yuki Tsunoda</h3>
            <h4 class="card__heading">22</h4>
          </div>
        </a>

        <a class="card" href="#">
          <div class="card__background" style="background-image: url('../Competidores/competidores/ricciardo.avif')"></div>
          <div class="card__content">
            <p class="card__category">Alpha Tauri RB</p>
            <h3 class="card__heading">Daniel Ricciardo</h3>
            <h4 class="card__heading">3</h4>
          </div>
        </a>

        <a class="card" href="#">
          <div class="card__background" style="background-image: url('../Competidores/competidores/hulkenberg.avif')"></div>
          <div class="card__content">
            <p class="card__category">Haas</p>
            <h3 class="card__heading">Nico Hulkenberg</h3>
            <h4 class="card__heading">27</h4>
          </div>
        </a>

        <a class="card" href="#">
          <div class="card__background" style="background-image: url('../Competidores/competidores/magnussen.avif')"></div>
          <div class="card__content">
            <p class="card__category">Haas</p>
            <h3 class="card__heading">Kevin Magnussen</h3>
            <h4 class="card__heading">20</h4>
          </div>
        </a>

        <a class="card" href="#">
          <div class="card__background" style="background-image: url('../Competidores/competidores/zhou.avif')"></div>
          <div class="card__content">
            <p class="card__category">Kick Sauber</p>
            <h3 class="card__heading">Zhou Guanyu</h3>
            <h4 class="card__heading">24</h4>
          </div>
        </a>

        <a class="card" href="#">
          <div class="card__background" style="background-image: url('../Competidores/competidores/bottas.avif')"></div>
          <div class="card__content">
            <p class="card__category">Kick Sauber</p>
            <h3 class="card__heading">Valtteri Bottas</h3>
            <h4 class="card__heading">77</h4>
          </div>
        </a>

        <a class="card" href="#">
          <div class="card__background" style="background-image: url('../Competidores/competidores/albon.avif')"></div>
          <div class="card__content">
            <p class="card__category">Williams</p>
            <h3 class="card__heading">Alexander Albon</h3>
            <h4 class="card__heading">23</h4>
          </div>
        </a>

        <a class="card" href="#">
          <div class="card__background" style="background-image: url('../Competidores/competidores/sargeant.avif')"></div>
          <div class="card__content">
            <p class="card__category">Williams</p>
            <h3 class="card__heading">Logan Sargeant</h3>
            <h4 class="card__heading">2</h4>
          </div>
        </a>

        <a class="card" href="#">
          <div class="card__background" style="background-image: url('../Competidores/competidores/gasly.avif')"></div>
          <div class="card__content">
            <p class="card__category">Alpine</p>
            <h3 class="card__heading">Pierre Gasly</h3>
            <h4 class="card__heading">10</h4>
          </div>
        </a>

        <a class="card" href="#">
          <div class="card__background" style="background-image: url('../Competidores/competidores/ocon.avif')"></div>
          <div class="card__content">
            <p class="card__category">Alpine</p>
            <h3 class="card__heading">Esteban Ocon</h3>
            <h4 class="card__heading">31</h4>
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