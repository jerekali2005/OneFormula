  <?php 
  include '../session_start.php';
  ?>




  <!DOCTYPE html>
  <!--[if IE 8 ]><html class="no-js oldie ie8" lang="en"> <![endif]-->
  <!--[if IE 9 ]><html class="no-js oldie ie9" lang="en"> <![endif]-->
  <!--[if (gte IE 9)|!(IE)]><!--><html class="no-js" lang="en"> <!--<![endif]-->
  <head>

    <body style="background-image: url(contact_back.png) no-repeat; background-size: ;">
    <!--- basic page needs
    ================================================== -->
    <meta charset="utf-8">
    <title>Tienda De Objetos-OneFormula</title>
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
    <link rel="stylesheet" href="css/tienda.css">
          

    <!-- script
    ================================================== -->
    <script src="js/modernizr.js"></script>
    <script src="js/pace.min.js"></script>
    <script src="js/tienda.js"></script>

    <!-- favicons
    ================================================== -->
    <link rel="shortcut icon" href="images/logo.gif" type="image/x-icon">
    <link rel="icon" href="images/logo.gif" type="image/x-icon">

    <style>
    
    body
      {
        background-image: url(contact_back.png);
      }


      .content {
              zoom: 90%; /* Aplica el zoom solo al contenido */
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
          <li class="current"><a href="index.php" title="">Noticias</a></li>									
          <li class="has-children current">
            <a href="../category.php" title="">Temporada</a>
            <ul class="sub-menu">
            <li><a href="Competidores/Competidores.php">Pilotos</a></li>
            <li><a href="Circuitos/Barein.php">Circuitos</a></li>
            
            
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



        </div>
      </div>
      <div class="content">
        <div class="store">
          <div class="store-big">
            <div class="store-section-info">
              <h1>ㅤㅤㅤㅤㅤㅤㅤㅤㅤㅤㅤㅤCARTAS COLECCIONABLES</h1>
            </div>
            <div class="store-items">

  <!--==================================================================================================== -->
            <?php
              $id_obj = 5;
              include('logica_tienda/mostrar_objeto.php');
            ?>  



            <?php
              $id_obj = 7;
              include('logica_tienda/mostrar_objeto.php');
            ?>  



              
          <?php
              $id_obj = 6;
              include('logica_tienda/mostrar_objeto.php');
          ?>


    <!--==================================================================================================== -->
            </div>
          </div>
          <div class="store-small">
            <div class="store-section-info">
              <h1>ㅤㅤㅤㅤㅤㅤㅤㅤㅤㅤSTICKERS</h1>
            </div>
            <div class="store-items-group">
              <div class="store-items">

  <!--==================================================================================================== -->
                <?php
              $id_obj = 4;
              include('logica_tienda/mostrar_objeto_small.php');
                ?>



              <?php
              $id_obj = 1;
              include('logica_tienda/mostrar_objeto_small.php');
                ?>


              <?php
              $id_obj = 3;
              include('logica_tienda/mostrar_objeto_small.php');
                ?>
  <!--==================================================================================================== -->

              </div>

              <div class="store-items">
                
              <?php
              $id_obj = 2;
              include('logica_tienda/mostrar_objeto_small.php');
                ?>


              <?php
              $id_obj = 8;
              include('logica_tienda/mostrar_objeto_small.php');
                ?>
                
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <p class="info-section">Estos Objetos son solo coleccionables.</p>
      
        




    <!-- footer
    ================================================== -->
    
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