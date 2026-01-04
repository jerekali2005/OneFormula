<?php
// Incluye la sesión para acceder a la información del usuario
include '../session_start.php';

// Establecer la cabecera de tipo JSON
header('Content-Type: application/json');

// Array para la respuesta
$response = array();

// Verifica si el id del objeto ha sido pasado
if (isset($_GET['id_obj'])) {
    $id_obj = intval($_GET['id_obj']);

    // Verifica si el usuario ya tiene el objeto en su inventario
    $query_check = "SELECT id_objeto FROM inventario WHERE userid = ? AND id_objeto = ?";
    $stmt_check = $conn->prepare($query_check);

    if ($stmt_check === false) {
        $response['success'] = false;
        $response['message'] = "Error en la preparación de la consulta: " . $conn->error;
        echo json_encode($response);
        exit;
    }

    $stmt_check->bind_param("ii", $_SESSION['userid'], $id_obj);
    $stmt_check->execute();
    $result_check = $stmt_check->get_result();

    if ($result_check->num_rows > 0) {
        // El usuario ya tiene el objeto
        $response['success'] = false;
        $response['message'] = "Ya tienes este objeto.";
        echo json_encode($response);
        exit;
    }

    // Consulta para obtener los detalles del objeto desde la tabla item_list
    $query = "SELECT nombre, price, descripcion, img FROM item_list WHERE id_obj = ?";
    $stmt = $conn->prepare($query);

    if ($stmt === false) {
        $response['success'] = false;
        $response['message'] = "Error en la preparación de la consulta: " . $conn->error;
        echo json_encode($response);
        exit;
    }

    $stmt->bind_param("i", $id_obj);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Obtén los detalles del objeto
        $item = $result->fetch_assoc();
        $price = $item['price'];

        // Consulta para obtener las formucoins del usuario
        $query_user = "SELECT formucoin FROM usuarios WHERE userid = ?";
        $stmt_user = $conn->prepare($query_user);

        if ($stmt_user === false) {
            $response['success'] = false;
            $response['message'] = "Error en la preparación de la consulta: " . $conn->error;
            echo json_encode($response);
            exit;
        }

        $stmt_user->bind_param("i", $_SESSION['userid']);
        $stmt_user->execute();
        $stmt_user->bind_result($formucoin);
        $stmt_user->fetch();
        $stmt_user->close();

        // Verifica si el usuario tiene suficientes formucoins
        if ($formucoin >= $price) {
            // Inserta el objeto en el inventario del usuario
            $query_insert = "INSERT INTO inventario (userid, nombre, descripcion, img, id_objeto) VALUES (?, ?, ?, ?, ?)";
            $stmt_insert = $conn->prepare($query_insert);

            if ($stmt_insert === false) {
                $response['success'] = false;
                $response['message'] = "Error en la preparación de la consulta: " . $conn->error;
                echo json_encode($response);
                exit;
            }

            $stmt_insert->bind_param("isssi", $_SESSION['userid'], $item['nombre'], $item['descripcion'], $item['img'], $id_obj);
            $stmt_insert->execute();

            // Verifica si la inserción fue exitosa
            if ($stmt_insert->affected_rows > 0) {
                // Actualiza las formucoins del usuario después de la compra
                $query_update = "UPDATE usuarios SET formucoin = formucoin - ? WHERE userid = ?";
                $stmt_update = $conn->prepare($query_update);

                if ($stmt_update === false) {
                    $response['success'] = false;
                    $response['message'] = "Error en la preparación de la consulta: " . $conn->error;
                    echo json_encode($response);
                    exit;
                }

                $stmt_update->bind_param("ii", $price, $_SESSION['userid']);
                $stmt_update->execute();

                // Responde con éxito
                $response['success'] = true;
                $response['message'] = "¡Compra exitosa!";
                $response['showConfetti'] = true; // Agregamos este campo
            } else {
                // Error al insertar el objeto en el inventario
                $response['success'] = false;
                $response['message'] = "Error al insertar el objeto en el inventario.";
            }
        } else {
            // No tiene suficientes monedas
            $response['success'] = false;
            $response['message'] = "No tienes suficientes formucoins.";
        }
    } else {
        $response['success'] = false;
        $response['message'] = "Objeto no encontrado.";
    }
} else {
    $response['success'] = false;
    $response['message'] = "ID de objeto no proporcionado.";
}

// Enviar respuesta en formato JSON
echo json_encode($response);

// Cierre de conexiones y liberación de recursos
$stmt->close();
$conn->close();

?>

