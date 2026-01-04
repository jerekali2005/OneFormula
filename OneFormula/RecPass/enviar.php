<?php
 //Import PHPMailer classes into the global namespace
require_once('passreset.php');
//These must be at the top of your script, not inside a function
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

//Load Composer's autoloader
require 'Mailer/PHPMailer/Exception.php';
require 'Mailer/PHPMailer/PHPMailer.php';
require 'Mailer/PHPMailer/SMTP.php';

//Create an instance; passing `true` enables exceptions

$mail = new PHPMailer(true);

try {

    //Server settings

    $mail->SMTPDebug = 0;                                       //Enable verbose debug output
    $mail->isSMTP();                                              //Send using SMTP
    $mail->Host       = 'smtp.gmail.com';                  //Set the SMTP server to send through           //outlook.office365.com
    $mail->SMTPAuth   =  true;                                  //Enable SMTP authentication
    $mail->Username   = 'sportclooooud@gmail.com';        //SMTP username
    $mail->Password   = 'rrgebzfjztokprtk';                     //SMTP password
    $mail->SMTPSecure = 'tls';  

    //Enable implicit TLS encryption

    $mail->Port       = 587;                             //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`
    $mail->SMTPOptions = array(
        'ssl' => array(
            'verify_peer' => false,
            'verify_peer_name' => false,
            'allow_self_signed' => true,
            
            )
        );
        
    //Recipients
    $mail->setFrom('sportclooooud@gmail.com', 'matias');
    $mail->addAddress($recipient_email);                                 // Utiliza la variable $recipient_email del archivo passreset.php          //Add a recipient  

    //Name is optional
    //Attachments

    $mail->addAttachment('newpass.php');                       //Add attachments
                                                               
    //Content
    $mail->isHTML(true);                                        //Set email format to HTML
    $mail->Subject = 'Recuperar contraseña';
    $mail->Body ='
        <!DOCTYPE html>
        <html>
        <head>
            <title>Recuperar contraseña</title>
            <style>
                /* Estilos CSS */
                body {
                    font-family: Arial, sans-serif;
                    background-color: #f4f4f4;
                    padding: 20px;
                }
                .container {
                    max-width: 600px;
                    margin: 0 auto;
                    background-color: #fff;
                    padding: 20px;
                    border-radius: 10px;
                    box-shadow: 0 0 10px rgba(0,0,0,0.1);
                }
                h1 {
                    color: #333;
                }
                .button {
                    display: inline-block;
                    background-color: #007bff;
                    color: #fff;
                    padding: 10px 20px;
                    text-decoration: none;
                    border-radius: 5px;
                }
            </style>
        </head>
        <body>
            <div class="container">
                <h1>Recuperar contraseña</h1>
                <p>Hola!, te enviamos este correo porque hubo una solicitud de restablecimiento de contraseña recientemente.</p>
                <p>Si fuiste tú quien solicitó el restablecimiento, haz clic en el siguiente botón para continuar:</p>
                <a href="localhost/OneFormula/RecPass/newpass.php" class="button">Restablecer contraseña</a>
                <p>Si no fuiste tú quien solicitó el restablecimiento, puedes ignorar este correo.</p>
            </div>
        </body>
        </html>
    ';

    $mail->send();
    echo 'Se ah enviado un mail para reestablecer su contraseña!';
    
}   
catch (Exception $e) 
{
    echo "Error al enviar el correo :( {$mail->ErrorInfo}";
}