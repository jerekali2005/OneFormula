<?php include '../../session_start.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="utf-8">
   <title>Abstract</title>
   <meta name="description" content="">  
   <meta name="author" content="">

   <!-- mobile specific metas -->
   <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

   <!-- CSS -->
   <link rel="stylesheet" href="../../Abstract10/css/base.css">
   <link rel="stylesheet" href="../../Abstract10/css/vendor.css">  
   <link rel="stylesheet" href="../../Abstract10/css/battle_menu.css">

   <!-- script -->
   <script src="../../Abstract10/js/modernizr.js"></script>
   <script src="../../Abstract10/js/pace.min.js"></script>

   <!-- favicons -->
   <link rel="shortcut icon" href="../../Abstract10/favicon.ico" type="image/x-icon">
   <link rel="icon" href="../../Abstract10/favicon.ico" type="image/x-icon">

   <style>
      /* Estilo del video de fondo */
      
      /* https://piccalil.li/blog/a-modern-css-reset/ */
      /* Box sizing rules */
      * {
          box-sizing: border-box;
      }

      /* Remove default margin */
      body, h1, h2, h3, h4, p, figure, blockquote, dl, dd {
          margin: 0;
      }

      /* Remove list styles */
      ul[role="list"], ol[role="list"] {
          list-style: none;
      }

      /* Set core root defaults */
      html:focus-within {
          scroll-behavior: smooth;
      }

      /* A elements that don't have a class get default styles */
      a:not([class]) {
          text-decoration-skip-ink: auto;
      }

      /* Make images easier to work with */
      img, picture {
          max-width: 100%;
          display: block;
      }

      .coin-icon {
          width: 40px;  
          height: 40px;
          margin-right: 10px; 
          display: inline-block; 
          vertical-align: middle; 
      }

      .OneCoins {
          font-size: 16px; 
          font-weight: bold;
          color: rgb(254, 254, 255); 
      }

      /* Remove all animations and transitions for people that prefer not to see them */
      @media (prefers-reduced-motion: reduce) {
          html:focus-within {
              scroll-behavior: auto;
          }
          *, *::before, *::after {
              animation-duration: 0.01ms !important;
              animation-iteration-count: 1 !important;
              transition-duration: 0.01ms !important;
              scroll-behavior: auto !important;
          }
      }
   </style>

   <style>
      @font-face {
          font-family: 'F1';
          src: url('../../PBD/Formula1-Regular-1.ttf') format('truetype');
      }
   </style>

   <style>
      main {
          display: grid;
          align-items: center;
          width: 100%;
          padding-top: 1rem;
      }

      .layout {
          display: grid;
          grid-gap: 1rem;
          grid-template-columns: min-content min-content min-content;
          grid-template-rows: min-content min-content;
      }

      .primary-button {
          grid-row: span 2 / span 2;
          grid-column: span 1 / span 1;
          height: 430px;
          width: 296px;
          background-color: black;
      }

      .secondary-button {
          grid-row: span 1 / span 1;
          grid-column: span 1 / span 1;
          width: 269px;
          height: 207px;
          background-color: black;
      }

      @media (min-width: 866px) {
          main {
              justify-content: center;
          }
      }
   </style>
</head>
<body>
   <!-- Video de fondo -->
   



	<!-- header 
   ================================================== -->
  <header class="short-header">   

	<div class="gradient-block"></div>	

            <div class="row header-content">

              <div class="logo">
                <a href="../../Abstract10/index.php">Author</a>
              </div>

              <nav id="main-nav-wrap">
                <ul class="main-navigation sf-menu">
                  <li class="current"><a href="../../Abstract10/index.php" title="">Noticias</a></li>									
                  <li class="has-children current">
                    <a href="" title="">Temporada</a>
                    <ul class="sub-menu">
                        <li><a href="../../Abstract10/Competidores/Competidores.php">Pilotos</a></li>
                        <li><a href="../../Abstract10/Circuitos/Barein.php">Circuitos</a></li>
                        <li><a href="../../Abstract10/clasificacion.php">Clasificacion</a></li>
                        <li><a href="../../Abstract10/indexCarreras.php">Calendario</a></li>
                    </ul>
                  </li>
                  <li class="has-children">
                    <a href="../../Abstract10/item_shop.php" title="">Tienda</a>
                    
                  </li>
                  <li><a href="../../Abstract10/API/hub-carreras/hub.php" title="">En Vivo</a></li>
                  <li><a href="battle.php" title="">Minijuegos</a></li>   	
                  <li><a href="../../Abstract10/contacto.php" title="">Perfil</a></li>	
                  <li><a href="../../close.php" title="">cerrar session</a></li>		

                  <li class="OneCoins">
                    <a title="">
                      <img src="../../Abstract10/gifs/Moneda oro.gif" alt="OneCoins" class="coin-icon"> <?php echo $coin; ?>
                    </a>
                  </li>
                  <li class="OneCoins">
                    <a title="">
                      <img src="../../Abstract10/gifs/Moneda Verde.gif" alt="FormulaCoins" class="coin-icon"> <?php echo $formucoin; ?>
                    </a>
                  </li>
                </ul>


              </nav> <!-- end main-nav-wrap -->


          <main>
            <wrapper>
                <div class="layout">
                  <fortnite-button class="primary-button"
                  data-url="battle.php"
                                  type="primary"
                                  color="yellow"
                                  text="One<br>Formula"
                                  subtext="Minijuegos">
                                  
                                  <!-- Añade la clase para evitar interferencia de estilos -->
                          
                  
                  <fortnite-button-image
                    src="assets/images/evie.webp"
                    transform: scaleX(-1);
                    top="18%"
                    left="-44%"
                    width="160%"
                    hover-scale="1.125"
                    hover-y="1.25rem">
                  </fortnite-button-image>

                  <!--VADER-->


                  <fortnite-button-image
                    src="assets/images/darth_vader.webp"     
                    bottom="-11%"
                    left="-17%"
                    width="154%"
                    transform-origin="55% 0%"
                    hover-scale="1.15"
                    hover-x="0.5rem"
                    hover-y="-0.25rem">

                  </fortnite-button-image>
                  </fortnite-button>
                  <fortnite-button class="secondary-button"
                  data-url="../Race/apuesta.php"
                                  type="secondary"
                                  color="blue"
                                  text="Carreras"
                                  subtext="Minijuego">
                  
                  
                  <fortnite-button-image
                    src="assets/images/stormfarer.webp"
                    top="0%"
                    left="0%"
                    width="110%"
                    hover-scale="1.15"
                    hover-y="0.85rem">
                  </fortnite-button-image>
                  
                  </fortnite-button>
                  <fortnite-button class="secondary-button"
                  data-url="../preguntados/index.php"
                                  type="secondary"
                                  color="blue"
                                  text="Preguntas"
                                  subtext="Minijuego">
                  <!--Indiana-->


                  
                  <fortnite-button-image
                    src="assets/images/indiana_jones.webp"
                    top="2%"
                    left="-17%"
                    width="135%"
                    hover-scale="1.15"
                    hover-y="0.85rem" >
                  </fortnite-button-image>
                  </fortnite-button>

          <!--Minigame3-->

                  <fortnite-button class="secondary-button"
                  data-url="../prediction/predict.php"
                                  type="secondary"
                                  color="blue"
                                  text="Prediccion"
                                  subtext="Minijuego">

          <!--BONUS REWARDS-->

                  
                  <fortnite-button-image
                    src="assets/images/adira.webp"
                    top="-6%"
                    left="-38%"
                    width="135%"
                    hover-scale="1.15"
                    hover-y="0.85rem">
                  </fortnite-button-image>
                 
                  </fortnite-button>


          <!--Item Shop-->

                  <fortnite-button class="secondary-button"
                  data-url="../../Abstract10/item_shop.php"
                                  type="secondary"
                                  color="blue"
                                  text="Objetos"
                                  subtext="Tienda De">
                  
                  
                <!--CREW-->

                  <fortnite-button-image
                    src="assets/images/mecha_strike_commander.webp"
                    top="2%"
                    left="5%"
                    width="90%"
                    hover-scale="1.15"
                    hover-y="0.85rem">
                  </fortnite-button-image>
                  </fortnite-button>
                </div>
              </main>
            <script src="batscript.js"></script>
    </wrapper>

            </body>
          </html>

</div>     		
	
</header> <!-- end header -->