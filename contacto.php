<?php
    ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
// Importar clases de PHPMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'src/PHPMailer/Exception.php';
require 'src/PHPMailer/PHPMailer.php';
require 'src/PHPMailer/SMTP.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $nombre = strip_tags(trim($_POST["nombre"]));
    $email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
    $telefono = strip_tags(trim($_POST["full_phone"]));
    $mensaje = htmlspecialchars($_POST["mensaje"]);

    if (empty($nombre) || empty($mensaje) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Por favor, completa el formulario correctamente.";
        exit;
    }

    $mail = new PHPMailer(true);

    try {
        // --- CONFIGURACIÓN DEL SERVIDOR SMTP (Ejemplo con Brevo o Gmail) ---
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com'; // Cambia esto por tu servidor SMTP
        $mail->SMTPAuth   = true;
        $mail->Username   = 'alexmg2197@gmail.com'; // Tu correo de registro en el SMTP
        $mail->Password   = 'hvop jbux pksc bvzv'; // Tu contraseña o API Key
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; 
        $mail->Port       = 587; // Puerto estándar permitido por InfinityFree

        // --- DESTINATARIOS ---
        $mail->setFrom('alexmg2197@gmail.com', 'Portafolio Contacto');
        $mail->addAddress('alexmg2197@gmail.com'); // TU CORREO DONDE RECIBES

        // --- CONTENIDO ---
        $mail->isHTML(true); // Texto plano como tenías originalmente
        $mail->CharSet = 'UTF-8';
        $mail->Subject = "🚀 Nuevo Mensaje de: $nombre";

        // Diseño del cuerpo del correo
        $cuerpoHTML = "
        <div style='background-color: #f4f7f6; padding: 40px; font-family: sans-serif;'>
            <div style='max-width: 600px; margin: 0 auto; bg-color: #ffffff; background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.1);'>
                <div style='background-color: #2563eb; padding: 20px; text-align: center;'>
                    <h1 style='color: white; margin: 0; font-size: 24px;'>Nuevo Contacto</h1>
                </div>
                
                <div style='padding: 30px;'>
                    <p style='color: #64748b; font-size: 14px; margin-bottom: 20px;'>Has recibido un mensaje desde tu portafolio web. Aquí están los detalles:</p>
                    
                    <table style='width: 100%; border-collapse: collapse;'>
                        <tr>
                            <td style='padding: 10px 0; border-bottom: 1px solid #e2e8f0; font-weight: bold; color: #1e293b;'>Nombre:</td>
                            <td style='padding: 10px 0; border-bottom: 1px solid #e2e8f0; color: #475569;'>$nombre</td>
                        </tr>
                        <tr>
                            <td style='padding: 10px 0; border-bottom: 1px solid #e2e8f0; font-weight: bold; color: #1e293b;'>Email:</td>
                            <td style='padding: 10px 0; border-bottom: 1px solid #e2e8f0; color: #2563eb;'>$email</td>
                        </tr>
                        <tr>
                            <td style='padding: 10px 0; border-bottom: 1px solid #e2e8f0; font-weight: bold; color: #1e293b;'>Teléfono:</td>
                            <td style='padding: 10px 0; border-bottom: 1px solid #e2e8f0; color: #475569;'>$telefono</td>
                        </tr>
                    </table>

                    <div style='margin-top: 30px;'>
                        <p style='font-weight: bold; color: #1e293b; margin-bottom: 10px;'>Mensaje:</p>
                        <div style='background-color: #f8fafc; padding: 15px; border-left: 4px solid #2563eb; color: #475569; font-style: italic;'>
                            $mensaje
                        </div>
                    </div>

                    <div style='margin-top: 30px; text-align: center;'>
                        <a href='mailto:$email' style='background-color: #2563eb; color: white; padding: 12px 25px; border-radius: 6px; text-decoration: none; font-weight: bold; display: inline-block;'>Responder al cliente</a>
                    </div>
                </div>

                <div style='background-color: #f8fafc; padding: 20px; text-align: center; border-top: 1px solid #e2e8f0;'>
                    <p style='color: #94a3b8; font-size: 12px; margin: 0;'>Este es un mensaje automático enviado desde tu sitio web.</p>
                </div>
            </div>
        </div>
        ";

        $mail->Body = $cuerpoHTML;
        // Texto alternativo para clientes de correo que no aceptan HTML
        $mail->AltBody = "Nuevo mensaje de: $nombre\nEmail: $email\nTeléfono: $telefono\nMensaje: $mensaje";

        $mail->send();
        
        echo "<script>
                alert('¡Mensaje enviado con éxito vía SMTP!');
                window.location.href = 'index.html'; 
              </script>";

    } catch (Exception $e) {
        echo "Error al enviar: {$mail->ErrorInfo}";
    }
} else {
    echo "Acceso no permitido.";
}
?>