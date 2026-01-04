<?php include '../session_start.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>About Me Profile card || Learning Robo</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="css/structure.css">
    <link rel="stylesheet" href="css/base.css">
    <link rel="stylesheet" href="css/vendor.css">
    <link rel="stylesheet" href="css/main.css">
    <link rel="stylesheet" href="css/profile.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css" integrity="sha512-+4zCK9k+qNFUR5X+cKL9EIR+ZOhtIloNl9GIKS57V1MyNsYpYcUrUeQc9vNfzsWfV28IaLL3i96P9sdNyeRssA==" crossorigin="anonymous" />
    <style>
        /* Estilos del modal2 */
        #itemModal2 {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 120%;
            height: 120%;
            overflow: auto;
            background-color: rgba(0, 0, 0, 0.8);
        }
        .modal-content2 {
         background: radial-gradient(circle, rgb(20, 20, 25), rgba(0, 0, 0, 1));
            margin: 10% auto;
            padding: 20px;
            border:none;
            border-radius:20px;
            width: 120%;
            height: 45%; /* Ancho del modal aumentado en un 10% */
            max-width: 660px; /* Ancho máximo del modal */
            display: flex; /* Flex para alinear imagen y texto */
        }
        .modal-item-image img {
            max-width: 300px; /* Tamaño de la imagen aumentado */
            height: 300px; /* Mantener la relación de aspecto */
            margin-right: 20px; /* Espacio entre imagen y texto */
            border:1px, solid grey;
            position: center;
            background: radial-gradient(circle, rgb(255, 0, 0), rgba(0, 0, 0, 1));
        }
        .modal-item-info {
            display: flex;
            flex-direction: column;
        }
        .modal-item-info h2 {
            margin: 0 0 10px 0;
            color:white; /* Espaciado inferior */
        }
        .close {
            cursor: pointer;
        }
    </style>
</head>
<body id="top">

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
                    <a title="">Temporada</a>
                    <ul class="sub-menu">
                        <li><a href="Competidores/Competidores.php" title="">Pilotos</a></li>
                        <li><a href="Circuitos/Barein.php" title="">Circuitos</a></li>
                        
                    </ul>
                </li>
                <li class="has-children">
                    <a href="item_shop.php" title="">Tienda</a>
                </li>
                <li><a href="API/hub-carreras/hub.php" title="">En Vivo</a></li>
                <li><a href="../minigame/menu/battle.php" title="">Minijuegos</a></li>
                <li class="current"><a href="contacto.php" title="">Perfil</a></li>    
                <li><a href="../close.php" title="">cerrar session</a></li>  
                                                
            </ul>
        </nav>
        <div class="search-wrap">
            <form role="search" method="get" class="search-form" action="#">
                <label>
                    <span class="hide-content">Search for:</span>
                    <input type="search" class="search-field" placeholder="Type Your Keywords" value="" name="s" title="Search for:" autocomplete="off">
                </label>
                <input type="submit" class="search-submit" value="Search">
            </form>
            <a href="#" id="close-search" class="close-btn">Close</a>
        </div>
        <div class="triggers">
            <a class="menu-toggle" href="#"><span>Menu</span></a>
        </div>
    </div>           
</header>

<div class="about-wrapper">
    <div class="about-left">
        <div class="about-left-content">
            <div>
                <div class="shadow">
                    <div class="about-img">
                        <img class="about   -img" src="<?php echo htmlspecialchars($_SESSION['picture']); ?>" alt="Imagen de perfil" />
                    </div>
                </div>
                <div class="info">
                    <h3>ㅤㅤㅤ</h3>
                    <h2><?php echo htmlspecialchars($_SESSION['user']); ?></h2> 
                    <h3>OneFormula User</h3>
                    <button id="selectProfilePicBtn">Selecciona tu foto</button>

                    <div id="profilePicModal" class="modal">
                        <div class="modal-content">
                            <span class="close">&times;</span>
                            <h2>Selecciona tu imagen de perfil</h2>
                            <div class="modal-inventory">
                                <?php
                                $avatarDirectory = __DIR__ . '/images/avatars/';
                                $avatarURL = 'images/avatars/';
                                
                                if (is_dir($avatarDirectory)) {
                                    $avatars = glob($avatarDirectory . "*.png");

                                    if ($avatars) {
                                        foreach ($avatars as $avatar) {
                                            $avatarName = basename($avatar);
                                            echo '<form action="logica_tienda/update_profile_pic.php" method="POST" style="display:inline-block;">';
                                            echo '<input type="hidden" name="avatar" value="' . htmlspecialchars($avatarName) . '">';
                                            echo '<div class="inventory-item" onclick="this.closest(\'form\').submit();">';
                                            echo '<img src="' . $avatarURL . $avatarName . '" alt="Avatar" width="150" height="200">';
                                            echo '</div>';
                                            echo '</form>';
                                        }
                                    } else {
                                        echo '<p>No hay avatares disponibles.</p>';
                                    }
                                } else {
                                    echo '<p>La carpeta de avatares no existe. Verifica la ruta.</p>';
                                }
                                ?>
                                <script>
                                document.getElementById('selectProfilePicBtn').onclick = function() {
                                    document.getElementById('profilePicModal').style.display = 'block';
                                }

                                document.querySelector('.close').onclick = function() {
                                    document.getElementById('profilePicModal').style.display = 'none';
                                }

                                window.onclick = function(event) {
                                    if (event.target == document.getElementById('profilePicModal')) {
                                        document.getElementById('profilePicModal').style.display = 'none';
                                    }
                                }
                                </script>
                            </div>
                        </div>
                    </div>
                </div>

                <ul class="icons">
                    <li class="OneCoins">
                        <a title="">
                            <img src="gifs/Moneda oro.gif" alt="OneCoins" class="coin-icon"> <?php echo htmlspecialchars($coin); ?>
                        </a>
                    </li>
                    <li class="OneCoins">
                        <a title="">
                            <img src="gifs/Moneda Verde.gif" alt="FormulaCoins" class="coin-icon"> <?php echo htmlspecialchars($formucoin); ?>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <div class="about-right">
        <?php
        // Conexión a la base de datos
        $conn = new mysqli("localhost", "root", "", "prueba");

        if ($conn->connect_error) {
            die("Conexión fallida: " . $conn->connect_error);
        }

        // Consulta para obtener los elementos del inventario
        $sql = "SELECT img, nombre, descripcion FROM inventario WHERE userid = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $_SESSION['userid']);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            // Mostrar los elementos del inventario en una cuadrícula
            while ($row = $result->fetch_assoc()) {
                // Convertir el BLOB en base64 para incrustarlo en la URI de datos
                $img_data = base64_encode($row['img']);
                $img_src = 'data:image/png;base64,' . $img_data;

                echo '<div class="inventory-item" onclick="openItemModal(\'' . htmlspecialchars($row['nombre']) . '\', \'' . htmlspecialchars($row['descripcion']) . '\', \'' . $img_src . '\')">';
                echo '<img src="' . $img_src . '" alt="' . htmlspecialchars($row['nombre']) . '" title="' . htmlspecialchars($row['nombre']) . '">';
                echo '</div>';
            }
        } else {
            echo '<p>No hay elementos en el inventario.</p>';
        }

        $stmt->close();
        $conn->close();
        ?>

        <!-- Modal para mostrar detalles del objeto -->
        <div id="itemModal" class="modal">
            <div class="modal-content2">
                
                <div class="modal-item-image">
                    <img id="itemImage" src="" alt="Item Image">
                </div>
                <div class="modal-item-info">
                    <h2 id="itemName"></h2>
                    <p id="itemDescription"></p>
                </div>
            </div>
        </div>

        <script>
            function openItemModal(name, description, imgSrc) {
                document.getElementById('itemName').innerText = name;
                document.getElementById('itemDescription').innerText = description;
                document.getElementById('itemImage').src = imgSrc;
                document.getElementById('itemModal').style.display = 'block';
            }

            function closeItemModal() {
                document.getElementById('itemModal').style.display = 'none';
            }

            // Cerrar el modal al hacer clic fuera de él
            window.onclick = function(event) {
                if (event.target == document.getElementById('itemModal')) {
                    closeItemModal();
                }
            }
        </script>
    </div>
</div>

</body>
</html>