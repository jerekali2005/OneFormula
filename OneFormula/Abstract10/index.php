<?php
// Inicia la sesión
session_start();

// Conexión a la base de datos
$servername = "localhost";
$username_db = "root";
$password_db = "";
$dbname = "prueba";

// Verifica si el usuario está autenticado
if (!isset($_SESSION['user'])) {
    die("Usuario no autenticado");
}

$user = $_SESSION['user']; // Asume que el nombre de usuario está en la sesión

$conn = new mysqli($servername, $username_db, $password_db, $dbname);

// Verifica la conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}


// Array de IDs de noticias a mostrar
$new_ids = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10]; // Cambia estos valores según los IDs que desees mostrar


// Consulta para obtener las monedas del usuario
$sql = "SELECT Coin, formucoin FROM usuarios WHERE user = ?";
$stmt = $conn->prepare($sql);

// Verifica si la consulta se preparó correctamente
if ($stmt === false) {
    die("Error en la consulta SQL: " . $conn->error);
}


// Consulta para las monedas del usuario
$stmt->bind_param("s", $user);
$stmt->execute();
$stmt->bind_result($coin, $formucoin);
$stmt->fetch();
$stmt->close();


?>


<!DOCTYPE html>
<html lang="en">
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
   <link rel="stylesheet" href="css/ruleta.css">

   <!-- script
   ================================================== -->
   <script src="js/modernizr.js"></script>
   <script src="js/pace.min.js"></script>

   <!-- favicons
   ================================================== -->
   <link rel="shortcut icon" href="images/logo.gif" type="image/x-icon">
   <link rel="icon" href="images/logo.gif" type="image/x-icon">
   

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
  

.color-picker-container {
    display: flex;
    justify-content: center;
    align-items: center; /* Centra verticalmente los elementos */
    background-color: #ffffff;
    padding: 5px 10px;
    border-radius: 40px;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    width: 750px; /* Ajustar este valor para hacer la barra más angosta */
}

.main-container {
    display: flex;
    justify-content: center; 
    height: auto;
    width: 400px;
    border-radius: 60px;
    opacity: 1;
    padding-top: .5rem;
    padding-bottom: .5rem;
    border: 1px solid transparent; /* Borde transparente */
    
    margin: 20px auto 0; /* Margin superior de 20px, y auto para centrar horizontalmente */
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); /* Sombra del borde */
}


.color-picker button {
   width: 30px; /* Ajusta el ancho del botón */
   height: 30px; /* Ajusta la altura del botón */
   border: 0px solid black; /* Agrega un borde para visibilidad */
   border-radius: 50%; /* Asegura que el botón sea circular */
   padding: 0; /* Elimina el padding interno */
   margin: 0; /* Elimina el margen externo */
   box-sizing: border-box; /* Incluye padding y border en el tamaño total */
   cursor: pointer;
   transition: transform 0.2s;
   background-size: cover; /* Ajustar imagen para cubrir el botón */
            background-position: center; /* Centrar la imagen */
            background-repeat: no-repeat; /* Evitar que la imagen se repita */
}

.color-picker button:hover {
   transform: scale(1.1); /* Aumenta el tamaño ligeramente en hover */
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
                  <a  title="">Temporada</a>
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

      </div>

	  
   </header>
   <div class="main-container">
	<div class="color-picker-container">
	   <div class="color-picker">
		  <button style="background-image: url(logos/rb.png);" onclick="changeColor('#0033A0')" title="Red Bull"></button>
		  <button style="background-image: url(logos/mc.jpg);" onclick="changeColor('#00D2BE')" title="Mercedes"></button>
		  <button style="background-image: url(logos/Ferrari-Logo.png);" onclick="changeColor('#E4002B')" title="Ferrari"></button>
		  <button style="background-image: url(logos/mclaren.webp);" onclick="changeColor('#FF6F00')" title="McLaren"></button>
		  <button style="background-image: url(logos/alpine.png);" onclick="changeColor('#0090FF')" title="Alpine"></button>
		  <button style="background-image: url(logos/alphatauri.jpg);" onclick="changeColor('#002F6C')" title="AlphaTauri"></button>
		  <button style="background-image: url(logos/williams.png);" onclick="changeColor('#4169E1')" title="Williams"></button>
		  <button style="background-image: url(logos/kicklogo.png);" onclick="changeColor('#33fa4e')" title="Kick"></button>
		  <button style="background-image: url(logos/as.jpg);" onclick="changeColor('#013220')" title="Aston Martin"></button>
		  <button style="background-image: url(logos/Logo_Haas_F1.png);" onclick="changeColor('#eb5252')" title="Haas"></button>
	   </div>
	</div>
 </div>
 <script>
	function changeColor(color) {
	   document.body.style.backgroundColor = color;
	}
 </script>

   <!-- Incluir el CSS -->
<link rel="stylesheet" href="css/color-picker.css">

<!-- Incluir el JavaScript -->
<script src="js/color-picker.js"></script>

</div>


			</nav> <!-- end main-nav-wrap -->

			
   	</div>     		
   	
   </header> <!-- end header -->



   <!-- masonry





   ================================================== -->
   
	




   <section id="bricks">

   	<div class="row masonry">

   		<!-- brick-wrapper -->
         <div class="bricks-wrapper">

         	<div class="grid-sizer"></div>

         	<div class="brick entry featured-grid animate-this">
         		<div class="entry-content">
         			<div id="featured-post-slider" class="flexslider">
			   			<ul class="slides">

				   			<li>
				   				<div class="featured-post-slide">

						   			<div class="post-background" style="background-image:url('images/brasil.jpg');"></div>

								   	<div class="overlay"></div>			   		

								   	<div class="post-content">
								   		<ul class="entry-meta">
												<li>Noviembre 3 - 2024</li> 
												<li><a href="#" ></a></li>				
											</ul>	

								   		<h1 class="slide-title"><a  title="">Grand Prix Brasil</a></h1> 
								   	</div> 				   					  
				   			
				   				</div>
				   			</li> <!-- /slide -->

				   			<li>
				   				<div class="featured-post-slide">

						   			<div class="post-background" style="background-image:url('images/vegas.jpg');"></div>

								   	<div class="overlay"></div>			   		

								   	<div class="post-content">
								   		<ul class="entry-meta">
												<li>Noviembre 24, 2024</li>
												<li><a href="#"></a></li>					
											</ul>	

								   		<h1 class="slide-title"><a  title="">Grand Prix las vegas</a></h1>
						   			</div>		   				   					  
				   			
				   				</div>
				   			</li> <!-- /slide -->

				   			<li>
				   				<div class="featured-post-slide">

						   			<div class="post-background" style="background-image:url('images/abudabi.jpg');;"></div>

								   	<div class="overlay"></div>			   		

								   	<div class="post-content">
								   		<ul class="entry-meta">
												<li>Diciembre 8, 2024</li>
												<li><a href="#" class="author"></a></li>					
											</ul>	

								   		<h1 class="slide-title"><a title="">Grand Prix Abu Dabi</a></h1>
						   			</div>

				   				</div>
				   			</li> <!-- end slide -->

				   		</ul> <!-- end slides -->
				   	</div> <!-- end featured-post-slider -->        			
         		</div> <!-- end entry content -->         		
         	</div>


			

         	<?php
// Generar artículos de noticias en la sección HTML correspondiente
foreach ($new_ids as $new_id) {
    // Consulta para obtener los datos de la noticia usando 'new_id'
    $sql_noticia = "SELECT header, tittle, body FROM noticias WHERE new_id = ?";
    $stmt_noticia = $conn->prepare($sql_noticia);
    if ($stmt_noticia === false) {
        die("Error en la consulta SQL de noticias: " . $conn->error);
    }
    
    $stmt_noticia->bind_param("i", $new_id); // Asociamos el new_id de la noticia
    $stmt_noticia->execute();
    $stmt_noticia->bind_result($header, $tittle, $body);
    
    // Verifica si se encontró la noticia
    if ($stmt_noticia->fetch()) {
        // Mostrar el artículo
        echo '<article class="brick entry animate-this">
                <div class="entry-thumb">
                    <a class="thumb-link">
                        <img src="../mostrar_imagen.php?new_id=' . htmlspecialchars($new_id) . '" alt="Test_Poho">                      
                    </a>
                </div>

                <div class="entry-text">
                    <div class="entry-header">
                        <div class="entry-meta">
                            <span class="cat-links">
                            <a>OneFormula</a> 
                            <a>' . htmlspecialchars($header) . '</a>
                            </span>			
                        </div>
                        <h1 class="entry-title"><a>' . htmlspecialchars($tittle) . '</a></h1>
                    </div>
                    <div class="entry-excerpt">
                        <p>ID de noticia: ' . htmlspecialchars($new_id) . '</p> <!-- Mostrar el ID aquí -->
                        ' . htmlspecialchars($body) . '
                    </div>
                </div>
            </article>';
    } else {
        // Si no se encuentra la noticia, muestra un mensaje
        echo '<p>No se encontró ninguna noticia con el ID ' . htmlspecialchars($new_id) . '.</p>';
    }

    $stmt_noticia->close(); // Cerrar la declaración
}

$conn->close(); // Cerrar la conexión
?>

            <!-- format audio here -->
             <!-- /article -->

         	<article class="brick entry format-quote animate-this" >


			<!-- ////////////////////////////////////////////////////////// -->
               <div class="entry-thumb">                  
	               <blockquote>
	                 	<p>
							"Estamos luchando contra nosotros mismos más que contra nuestros rivales."						</p>

	                 	<cite>Toto Wolf</cite> 
	               </blockquote>	          
               </div>   
			<!-- ////////////////////////////////////////////////////////// -->

        		</article> <!-- end article -->

         	

        		

<!-- ////////////////////////////////////////////////////////// -->
        		<article class="brick entry format-link animate-this">

               <div class="entry-thumb">
                  <div class="link-wrap">
	                 	<p>¿Quiere ver la F1 en vivo? <br> Consegui tu suscripcion de Star+	.</p>
	                 	<cite>
	                 		<a target="_blank" href="https://www.starplus.com/es-ar">http://www.star+.com</a>
	                 	</cite>
	               </div>	
               </div>               
               
        		</article> <!-- end article -->


         	

        		

        		
         </div> <!-- end brick-wrapper --> 

   	</div> <!-- end row -->


   </section> <!-- end bricks -->

   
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
   <script src="js/jquery.appear.js"></script>
   <script src="js/main.js"></script>

</body>

</html>