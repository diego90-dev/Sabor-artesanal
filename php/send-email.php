<?php
$to = "kiyodc117@gmail.com"; // Tu correo
$subject = "Nuevo pedido desde la web";

$name = $_POST['name'];
$email = $_POST['email'];
$combo = $_POST['subject'];
$message = $_POST['message'];

$body = "Nombre: $name\n";
$body .= "Email: $email\n";
$body .= "Combo deseado: $combo\n";
$body .= "Mensaje:\n$message";

$headers = "From: $email";

if (mail($to, $subject, $body, $headers)) {
  echo "Gracias por tu pedido. Te contactaremos pronto.";
} else {
  echo "Hubo un error al enviar el mensaje. Intenta nuevamente.";
}
?>