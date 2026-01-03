<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Recoger los datos y limpiar espacios
    $nombre = strip_tags(trim($_POST["nombre"]));
    $email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
    $telefono = strip_tags(trim($_POST["full_phone"])); // El valor con la bandera
    $mensaje = htmlspecialchars($_POST["mensaje"]);

    // 2. Validaciones simples
    if (empty($nombre) || empty($mensaje) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Por favor, completa el formulario correctamente.";
        exit;
    }

    // 3. Configurar el correo
    $destinatario = "alexmg2197@gmail.com"; // AQUÍ VA TU CORREO
    $asunto = "Nuevo contacto desde mi Portafolio: $nombre";

    $contenido = "Has recibido un nuevo mensaje de tu portafolio:\n\n";
    $contenido .= "Nombre: $nombre\n";
    $contenido .= "Correo: $email\n";
    $contenido .= "Teléfono: $telefono\n";
    $contenido .= "Mensaje:\n$mensaje\n";

    $headers = "From: $email\r\n";
    $headers .= "Reply-To: $email\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

    // 4. Enviar el correo
    if (mail($destinatario, $asunto, $contenido, $headers)) {
        // Redirigir a una página de éxito o mostrar mensaje
        echo "<script>
                alert('¡Mensaje enviado con éxito!');
                window.location.href = 'index.html'; 
              </script>";
    } else {
        echo "Lo sentimos, hubo un error al enviar tu mensaje.";
    }
} else {
    echo "Acceso no permitido.";
}
?>