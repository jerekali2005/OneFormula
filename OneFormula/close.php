<?php

include("lobby.php");

session_start();
session_destroy();
echo "su sesion se ah cerrado correctamente";
header('Location:PBD/Login.php');


?>