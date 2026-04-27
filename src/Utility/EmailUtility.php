<?php
namespace App\Utility;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

class EmailUtility {
    public static function sendTestEmail() {
        $mail = new PHPMailer(true);
        try {
            // Server settings
            $mail->isSMTP();                                           // Send using SMTP
            $mail->Host       = 'smtp.gmail.com';                    // Set the SMTP server to send through
            $mail->SMTPAuth   = true;                                  // Enable SMTP authentication
            $mail->Username   = 'chemistry010612@gmail.com';              // SMTP username
            $mail->Password   = 'ugkl glgc gbyb deds';                       // SMTP password
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;        // Enable TLS encryption; `PHPMailer::ENCRYPTION_SMTPS` also accepted  PHPMailer::ENCRYPTION_STARTTLS
            $mail->Port       = 587;                                   // TCP port to connect to

            // Recipients
            $mail->setFrom('no-reply@testing.com', 'Test Mailer');
            $mail->addAddress('chemistry010612@gmail.com');            // Add a recipient

            // Content
            $mail->isHTML(true);                                       // Set email format to HTML
            $mail->Subject = 'Testing send email';
            $mail->Body    = 'Please send the email, please pls pls.';

            $mail->send();
            return 'Message has been sent';
        } catch (Exception $e) {
            return "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
        }
    }
}
