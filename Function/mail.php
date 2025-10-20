<?php

    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\Exception;

    
    
    function EnvoyerEmailSMTP($to, $subject, $messageHtml, $fromEmail = 'test@example.com', $fromName = 'Php up') {
        $mail = new PHPMailer(true);
    
        try {
    
            $mail->isSMTP();
            $mail->Host = 'localhost';
            $mail->Port = 1025;
            $mail->SMTPAutoTLS = false;
            $mail->SMTPSecure = '';
    
            $mail->setFrom($fromEmail, $fromName);
            $mail->addAddress($to);
    
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body    = $messageHtml;
    
            $mail->send();
            return true;
        } catch (Exception $e) {
            error_log("Erreur d'envoi : " . $mail->ErrorInfo);
            return false;
        }
    }