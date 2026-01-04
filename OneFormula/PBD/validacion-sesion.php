<?php
session_start();

if (!isset($_SESSION['userid'])) {
    header("../Lobby/lobby.php")
    exit();
}
else
{
    echo("hay un problema con las credenciales");

}

?>
