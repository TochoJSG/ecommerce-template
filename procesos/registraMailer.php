<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

class Mailer{ 
    function enviarMail($email,$asunto,$cuerpo){
        require_once './configuracion/config.php';
        require 'phpMailer/src/PHPMailer.php';
        require 'phpMailer/src/SMTP.php';
        require 'phpMailer/src/Exception.php';
    
        $mail = new PHPMailer(true);//Create an instance; passing `true` enables exceptions

        try {
            //Server settings
            $mail->SMTPDebug = SMTP::DEBUG_OFF; // SMTP::DEBUG_SERVER;  //Enable verbose debug output
            $mail->isSMTP();                                            //Send using SMTP
            $host = 'smtp.gmail.com';     // check_host_availability('mail.comercializadora-tocha.com') ? 'mail.comercializadora-tocha.com' : 'smtp.hostinger.com';
            $mail->Host       = $host;
            
            $mail->SMTPAuth   = true;         // Enable SMTP authentication                               //Enable SMTP authentication
            $mail->Username   = GMAIL_MAIL;    //SMTP username
            $mail->Password   = PASSWORD_GMAIL;                   //SMTP password
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
            $mail->Port       = 465;//;587                              //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`
           
            //Content
            $mail->setFrom(GMAIL_MAIL,'Comercializadora Tocha');
            $mail->addAddress($email);

            $mail->isHTML(true);                                  //Set email format to HTML
            $mail->CharSet = 'UTF-8';
            $mail->Subject = $asunto;
            $mail->Body    = $cuerpo;//utf8_decode($cuerpo);
            $mail->AltBody = $cuerpo;

            $mail->setLanguage('es','phpMailer/language/phpmailer.lang-es.php');
            if( $mail->send() ){
                return true;
            }else{
                return false;
            }
        } catch(Exception $e){
            error_log("Message could not be sent. Mailer Error: {$mail->ErrorInfo}");
            return false;
        }
    }
}
?>