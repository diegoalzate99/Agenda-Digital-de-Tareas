<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// ✅ Ajuste correcto de ruta en AppServ
require __DIR__ . '/../vendor/autoload.php';  // << ya no sube 2 niveles

/**
 * Enviar correo con PHPMailer (AgendaDigital)
 * -------------------------------------------
 * @param string $destino  Correo del destinatario
 * @param string $asunto   Asunto del mensaje
 * @param string $html     Contenido HTML
 * @return array ['ok'=>bool, 'error'=>string?]
 */
function enviar_correo(string $destino, string $asunto, string $html): array {
  $mail = new PHPMailer(true);

  try {
    // Configuración SMTP
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'agendadigitalsoporte@gmail.com'; // tu correo
    $mail->Password   = 'joloxktbdchybqpb';              // tu token de aplicación
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;
    $mail->CharSet    = 'UTF-8';

    // Datos del remitente y destinatario
    $mail->setFrom('agendadigitalsoporte@gmail.com', 'Agenda Digital');
    $mail->addAddress($destino);
    $mail->isHTML(true);
    $mail->Subject = $asunto;
    $mail->Body    = $html;
    $mail->AltBody = strip_tags($html);

    // Enviar correo
    $mail->send();
    return ['ok' => true];

  } catch (Exception $e) {
    return ['ok' => false, 'error' => $mail->ErrorInfo];
  }
}
