<?php
// Esto asegura que la respuesta sea tratada como JSON
header('Content-Type: application/json');

$msg = array();

// Solo procesa si la petición es POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Captura y limpia los datos del formulario
    $name = trim($_POST['contact-name']);
    $phone = trim($_POST['contact-phone']);
    $email = trim($_POST['contact-email']);
    $subject = trim($_POST['subject']);
    $message = trim($_POST['contact-message']);

    // Validaciones
    if (empty($name)) {
        $msg['err'] = "El nombre no puede estar vacío.";
        $msg['field'] = "contact-name";
        $msg['code'] = false;
    } else if (empty($phone)) {
        $msg['err'] = "El número de teléfono no puede estar vacío.";
        $msg['field'] = "contact-phone";
        $msg['code'] = false;
    } else if (!preg_match("/^[0-9\-\+]{4,17}$/", $phone)) {
        $msg['err'] = "Por favor, introduce un número de teléfono válido.";
        $msg['field'] = "contact-phone";
        $msg['code'] = false;
    } else if (empty($email)) {
        $msg['err'] = "El correo electrónico no puede estar vacío.";
        $msg['field'] = "contact-email";
        $msg['code'] = false;
    } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $msg['err'] = "Por favor, introduce una dirección de correo válida.";
        $msg['field'] = "contact-email";
        $msg['code'] = false;
    } else if (empty($message)) {
        $msg['err'] = "El mensaje no puede estar vacío.";
        $msg['field'] = "contact-message";
        $msg['code'] = false;
    } else {
        // Enviar el correo si todo está bien
        $to = 'javierblas0201@gmail.com';
        $subject_email = "Mensaje de Contacto: " . $subject;

        $body = "<html><body>";
        $body .= "<h2>Nuevo mensaje de contacto</h2>";
        $body .= "<p><strong>Nombre:</strong> " . htmlspecialchars($name) . "</p>";
        $body .= "<p><strong>Teléfono:</strong> " . htmlspecialchars($phone) . "</p>";
        $body .= "<p><strong>Email:</strong> " . htmlspecialchars($email) . "</p>";
        $body .= "<p><strong>Asunto:</strong> " . htmlspecialchars($subject) . "</p>";
        $body .= "<p><strong>Mensaje:</strong> <br>" . nl2br(htmlspecialchars($message)) . "</p>";
        $body .= "</body></html>";

        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
        $headers .= "From: proyect <javierblas0201@gmail.com>" . "\r\n";
        $headers .= "Reply-To: " . $email . "\r\n";
        
        if (mail($to, $subject_email, $body, $headers)) {
            $msg['success'] = "¡El mensaje se ha enviado con éxito!";
            $msg['code'] = true;
        } else {
            $msg['err'] = "Error al enviar el mensaje. Inténtalo de nuevo más tarde.";
            $msg['code'] = false;
        }
    }
} else {
    $msg['err'] = "Acceso no válido al formulario.";
    $msg['code'] = false;
}

echo json_encode($msg);
?>