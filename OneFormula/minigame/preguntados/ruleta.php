<?php
session_start();

header('Content-Type: application/json');

if (!isset($_SESSION['user'])) {
    echo json_encode(['success' => false, 'message' => 'No user logged in']);
    exit();
}

$username = $_SESSION['user'];
$servername = "localhost";
$username_db = "root";
$password_db = "";
$dbname = "prueba";

$conn = new mysqli($servername, $username_db, $password_db, $dbname);

if ($conn->connect_error) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit();
}

$action = json_decode(file_get_contents('php://input'), true)['spin'];

if ($action) {
    $sql = "SELECT Coin FROM usuarios WHERE user='$username'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        $coins = $row['Coin'];

        if ($coins >= 150) {
            $coins -= 150;
            $sql = "UPDATE usuarios SET Coin='$coins' WHERE user='$username'";
            $conn->query($sql);

            $_SESSION['coins'] = $coins;
            echo json_encode(['success' => true, 'coins' => $coins]);
        } else {
            echo json_encode(['success' => false, 'message' => 'No tienes suficientes monedas para girar la ruleta.']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Usuario no encontrado']);
    }
}

$conn->close();
?>
