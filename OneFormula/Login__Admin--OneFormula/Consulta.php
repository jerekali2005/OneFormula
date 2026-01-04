<?php
include "conexion.php";
?>
<!DOCTYPE html>
<html>
<head>
    <title> DATOS GUARDADOS</title>
</head>
<body>
    <center>
        <h1> DATOS GUARDADOS </h1>
        <table>
            <tr>
                <th> nombreES </th>
                <th> IDescuderia </th>
                <th> mailCONTACTO </th>
                <th> certificado</th>
            </tr>
            <?php
            $query = mysqli_query($conexion, "SELECT * FROM user_admin");
            $result = mysqli_num_rows($query);
            if ($result>0) {
            
                while ($data = mysqli_fetch_array($query)) {

                ?>
                <tr>
                    <td><?php echo $data['IDes'] ?></td>
                    <td><?php echo $data['userES'] ?></td>
                    <td><?php echo $data['mailES'] ?></td>
                    <td><img src="data:image/jpg;base64, <?php echo base64_encode($data['imagen']) ?>"></td>
                    
                </tr>

                <?php

                }
            }
            ?>
            </table>
            <button><a href="index.php">Regresar</a><button>
        </center>

        </body>
        </html>