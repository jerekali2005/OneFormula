<?php
  require_once ("Mailer/PHPMailer/class PHPMailer.php");
  $Correo = new PHPMailer();
  $Correo->IsSMTP();
  $Correo->SMTPAuth = true;
  $Correo->SMTPSecure = "tls";
  $Correo->Host = "smtp.mail.yahoo.com";
  $Correo->Port = 587;

  $Correo->UserName = "sportclooooud@yahoo.com";
  
  $Correo->Password = "One_Formula_2023";

  $Correo->SetFrom('sportclooooud@yahoo.com','De Yo');
  $Correo->FromName = "From";
  $Correo->AddAddress("homero10joaquin@gmail.com");

  $Correo->Subject = "Prueba con PHPMailer";

  $Correo->Body = "<H3>Bienvenido! Esto Funciona!</H3>";
  
  $Correo->IsHTML (true);
  if (!$Correo->Send())
  {
    echo "Error: $Correo->ErrorInfo";
  }
  else
  {
    echo "Message Sent!";
  }
?>