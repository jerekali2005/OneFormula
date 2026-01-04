<?php include '../../../session_start.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OneFormula - HubCarreras</title>
    <link rel="stylesheet" href="syles.css">
    <link rel="stylesheet" href="../../css/base.css">
   <link rel="stylesheet" href="../../css/vendor.css">  
   <link rel="stylesheet" href="../../css/main.css">
   
   <style>
    /* https://piccalil.li/blog/a-modern-css-reset/ */
    /* Box sizing rules */
    *,
    *::before,
    *::after {
      box-sizing: border-box;
    }

    /* Remove default margin */
    body,
    h1,
    h2,
    h3,
    h4,
    p,
    figure,
    blockquote,
    dl,
    dd {
      margin: 0;
    }


    body
    {
      
      background-image: url(fotos/fo.jpg);
    }

    /* Remove list styles on ul, ol elements with a list role, which suggests default styling will be removed */
    ul[role="list"],
    ol[role="list"] {
      list-style: none;
    }

    /* Set core root defaults */
    html:focus-within {
      scroll-behavior: smooth;
    }

    /* Set core body defaults */
   
    /* A elements that don't have a class get default styles */
    a:not([class]) {
      text-decoration-skip-ink: auto;
    }

    /* Make images easier to work with */
    img,
    picture {
      max-width: 100%;
      display: block;
    }

    /* Inherit fonts for inputs and buttons */
    input,
    button,
    textarea,
    select {
      font: inherit;
    }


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



    /* Remove all animations and transitions for people that prefer not to see them */
    @media (prefers-reduced-motion: reduce) {
      html:focus-within {
      scroll-behavior: auto;
      }
      *,
      *::before,
      *::after {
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




<header class="short-header">   

      <div class="gradient-block"></div>   

      <div class="row header-content">

         <div class="logo">
            <a href="../../index.php">Author</a>
         </div>

         <nav id="main-nav-wrap">
            <ul class="main-navigation sf-menu">
               <li class="current"><a href="../../index.php" title="">Noticias</a></li>                                    
               <li class="has-children current">
                  <a  title="">Temporada</a>
                  <ul class="sub-menu">
                     <li><a href="../../Competidores/Competidores.php">Pilotos</a></li>
                     <li><a href="../../Circuitos/Barein.php">Circuitos</a></li>
                     <li><a href="../../clasificacion.php">Clasificacion</a></li>
                     <li><a href="../../indexCarreras.php">Calendario</a></li>
                  </ul>
               </li>
               <li class="has-children">
                  <a href="../../item_shop.php" title="">Tienda</a>
               </li>
               <li><a href="hub.php" title="">En Vivo</a></li>
               <li><a href="../../../minigame/menu/battle.php" title="">Minijuegos</a></li>    
               <li><a href="../../contacto.php" title="">Perfil</a></li>    
               <li><a href="../../../close.php" title="">cerrar session</a></li>
			      

               <li class="OneCoins">
					<a title="">
						<img src="../../gifs/Moneda oro.gif" alt="OneCoins" class="coin-icon"> <?php echo $coin; ?>
					</a>
				</li>
				<li class="OneCoins">
					<a title="">
						<img src="../../gifs/Moneda Verde.gif" alt="FormulaCoins" class="coin-icon"> <?php echo $formucoin; ?>
					</a>
				</li>
			 </ul>

               

      </div>

	  
   </header>



<body>



    <h1></h1>
    <p></p>
    <section class="main">
    
        <div class="wrap wrap--1">
            <a href="../X/Calendario/call.php">
              <div class="container container--1">
                <p>Calendario</p>
              </div>
            </a>
          </div>
          
          <div class="wrap wrap--2">
            <a href="../X/Mundial_Pilotos/mun.php">
                <div class="container container--2">
                <p>Clasificación</p>
              </div>
            </a>
          </div>
          
          <div class="wrap wrap--3">
            <a href="../OF/index.php">
              <div class="container container--3">
                <p>Análisis Carrera</p>
              </div>
            </a>
          </div>

            <!-- Nueva sección para En Vivo -->
        <div class="wrap wrap--4">
            <a href="../Vivo/vivo.php">
              <div class="container container--4">
                <p>En Vivo</p>
              </div>
            </a>
        </div>
        
          
    </section>
    <script src="app.js"></script>
    </body>
</html>