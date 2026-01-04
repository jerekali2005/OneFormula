<?php include '../session_start.php'; ?>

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
   <link rel="stylesheet" href="css/base.css">
   <link rel="stylesheet" href="css/vendor.css">  
   <link rel="stylesheet" href="css/main.css">
   <link rel="stylesheet" href="css/stylecircuitos.css">
        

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
			            <li><a href="../Circuitos/Barein.php">Circuitos</a></li>
			            <li><a href="clasificacion.php">Clasificacion</a></li>
						<li><a href="OneFormula2/OneFormula2/OneForumla-Carreras/fechas.php">Calendario</a></li>
			         </ul>
					</li>
					<li class="has-children">
						<a href="item_shop.php" title="">Tienda</a>
						
					</li>
					<li><a href="style-guide.php" title="">En Vivo</a></li>
					<li><a href="about.php" title="">Sobre Nosotros</a></li>	
					<li><a href="contacto.php" title="">Perfil</a></li>										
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
				<a class="search-trigger" href="#"><i class="fa fa-search"></i></a>
				<a class="menu-toggle" href="#"><span>Menu</span></a>
			</div> <!-- end triggers -->	
   		
   	</div>     		
   	
   </header> <!-- end header -->




  <div class="contenedor">
    <div class="boton-container">
      <div class="boton-par">
        <button class="boton-imagen">    
          <img src="images/3.png" alt="Icono 1">    
          <span>Grand Prix Barein</span>   
          <span class="descripcion">Circuito Internacional de Baréin</span>
        </button>
  
        <button class="boton-imagen">
          <img src="images/3.png" alt="Icono 1">
          <span>Grand Prix Arabia Saudita</span>
          <span class="descripcion">Jeddah Corniche Circuit</span>
        </button>
      </div>
  
      <div class="boton-par">
        <button class="boton-imagen">
          <img src="images/3.png" alt="Icono 1">
          <span>Grand Prix Australia</span>
          <span class="descripcion">Circuito de Albert Park</span>
        </button>
  
        <button class="boton-imagen">
          <img src="images/3.png" alt="Icono 1">
          <span>Grand Prix Japon</span>
          <span class="descripcion">Circuito de Suzuka</span>
        </button>
      </div>
  
      <div class="boton-par">
        <button class="boton-imagen">
          <img src="images/3.png" alt="Icono 1">
          <span>Grand Prix China</span>
          <span class="descripcion">Circuito Internacional de Shanghái</span>
        </button>
  
        <button class="boton-imagen">
          <img src="images/3.png" alt="Icono 1">
          <span>Grand Prix Miami</span>
          <span class="descripcion">Miami International Autodrome</span>
        </button>

        <div class="boton-par">
          <button class="boton-imagen">
            <img src="images/3.png" alt="Icono 1">
            <span>Grand Prix Emilia-Romaña</span>
            <span class="descripcion">Autodromo Enzo e Dino Ferrari</span>
          </button>

          <button class="boton-imagen">
            <img src="images/3.png" alt="Icono 1">
            <span>Grand Prix Monaco </span>
            <span class="descripcion">Circuit de Monaco</span>
          </button>

          <div class="boton-par">
            <button class="boton-imagen">
              <img src="images/3.png" alt="Icono 1">
              <span>Grand Prix Canada</span>
              <span class="descripcion">Circuito Gilles Villeneuve</span>
            </button>

            <button class="boton-imagen">
              <img src="images/3.png" alt="Icono 1">
              <span>Grand Prix España </span>
              <span class="descripcion">Circuito de Barcelona - Catalunya</span>
            </button>

            <div class="boton-par">
              <button class="boton-imagen">
                <img src="images/3.png" alt="Icono 1">
                <span>Grand Prix Austria</span>
                <span class="descripcion">Red Bull Ring</span>
              </button>
  
              <button class="boton-imagen">
                <img src="images/3.png" alt="Icono 1">
                <span>Grand Prix Gran Bretaña </span>
                <span class="descripcion">Circuito de Silverstone</span>
              </button>

              <div class="boton-par">
                <button class="boton-imagen">
                  <img src="images/3.png" alt="Icono 1">
                  <span>Grand Prix Hungria</span>
                  <span class="descripcion">Hungaroring</span>
                </button>
    
                <button class="boton-imagen">
                  <img src="images/3.png" alt="Icono 1">
                  <span>Grand Prix Belgica </span>
                  <span class="descripcion">Circuito de Spa-Francorchamps</span>
                </button>

                <div class="boton-par">
                  <button class="boton-imagen">
                    <img src="images/3.png" alt="Icono 1">
                    <span>Grand Prix Paises Bajos</span>
                    <span class="descripcion">Circuito de Zandvoort</span>
                  </button>
      
                  <button class="boton-imagen">
                    <img src="images/3.png" alt="Icono 1">
                    <span>Grand Prix Italia </span>
                    <span class="descripcion">Autodromo Nacional de Monza</span>
                  </button>

                  <div class="boton-par">
                    <button class="boton-imagen">
                      <img src="images/3.png" alt="Icono 1">
                      <span>Grand Prix Azerbayan</span>
                      <span class="descripcion">Circuito callejero de Bakú</span>
                    </button>
        
                    <button class="boton-imagen">
                      <img src="images/3.png" alt="Icono 1">
                      <span>Grand Prix Singapur </span>
                      <span class="descripcion">Circuito Urbano Marina Bay</span>
                    </button>

                    <div class="boton-par">
                      <button class="boton-imagen">
                        <img src="images/3.png" alt="Icono 1">
                        <span>Grand Prix Estados Unidos</span>
                        <span class="descripcion">Circuito de las Américas</span>
                      </button>
          
                      <button class="boton-imagen">
                        <img src="images/3.png" alt="Icono 1">
                        <span>Grand Prix Mexico </span>
                        <span class="descripcion">Autódromo Hermanos Rodríguez</span>
                      </button>

                      <div class="boton-par">
                        <button class="boton-imagen">
                          <img src="images/3.png" alt="Icono 1">
                          <span>Grand Prix Brasil</span>
                          <span class="descripcion">Interlagos</span>
                        </button>
            
                        <button class="boton-imagen">
                          <img src="images/3.png" alt="Icono 1">
                          <span>Grand Prix De Las Vegas </span>
                          <span class="descripcion">Las Vegas Street Circuit</span>
                        </button>

                        <div class="boton-par">
                          <button class="boton-imagen">
                            <img src="images/3.png" alt="Icono 1">
                            <span>Grand Prix Qatar</span>
                            <span class="descripcion">Circuito Internacional de Losail</span>
                          </button>
              
                          <button class="boton-imagen">
                            <img src="images/3.png" alt="Icono 1">
                            <span>Grand Prix Abu Dabi </span>
                            <span class="descripcion">Yas Marina Circuit</span>
                          </button>
      </div>
    </div>
  </div>

   <!-- footer
   ================================================== -->
   <footer>

    <div class="footer-main">

      <div class="row">  

         <div class="col-four tab-full mob-full footer-info">            

             <h4>Sobre nosotros</h4>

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

           <h4>Valoranos!</h4>

           <p>Envia tu opinion acerca de OneFormula.</p>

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
              <span>©  2024</span> 
              <span>Diseñado Por <a>SportCloud</a></span>		         	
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
  <script src="js/jquery.appear.js"></script>
  <script src="js/main.js"></script>

</body>

</html>
