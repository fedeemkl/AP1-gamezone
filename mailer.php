<?php
require_once 'PHPMailer/PHPMailer.php';
require_once 'PHPMailer/SMTP.php';
require_once 'PHPMailer/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

function envoiMail($email, $objet, $message) {
    $mail = new PHPMailer(true);

    try {
        // Serveur SMTP (exemple avec Gmail — à adapter)
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'ton.adresse@gmail.com';
        $mail->Password   = 'ton_mot_de_passe_application';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        $mail->CharSet    = 'UTF-8';

        // Destinataire
        $mail->setFrom('noreply@gamezone.fr', 'GameZone');
        $mail->addAddress($email);

        // Contenu
        $mail->Subject = $objet;
        $mail->Body    = $message;

        $mail->send();
    } catch (Exception $e) {
        // En cas d'erreur, on ne bloque pas l'inscription
        error_log("Erreur envoi mail : " . $mail->ErrorInfo);
    }
}