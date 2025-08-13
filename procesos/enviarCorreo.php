<?php
use PHPMailer\PHPMailer\{PHPMailer,Exception,SMTP};
/*use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;*/
require '../configuracion/credentials.php';
require 'phpMailer/src/PHPMailer.php';
require 'phpMailer/src/SMTP.php';
require 'phpMailer/src/Exception.php';

function check_host_availability($host, $port = 465, $timeout = 10) {
    $connection = @fsockopen($host, $port, $errno, $errstr, $timeout);// Intentar abrir una conexión con el host en el puerto especificado
    if(is_resource($connection)){// Si la conexión fue exitosa, devuelve true. Si no, devuelve false.
        fclose($connection);  // Cerrar la conexión si está disponible
        return true;
    }else{
        return false;
    }
}


$mail = new PHPMailer(true);//Create an instance; passing `true` enables exceptions

try {
    //Server settings
    $mail->SMTPDebug = SMTP::DEBUG_SERVER; //SMTP::DEBUG_OFF;   //Enable verbose debug output
    $mail->isSMTP();                                            //Send using SMTP
    $host = check_host_availability('mail.comercializadora-tocha.com') ? 'mail.comercializadora-tocha.com' : 'smtp.hostinger.com';
    $mail->Host       = $host;
    
    $mail->SMTPAuth   = true;         // Enable SMTP authentication                               //Enable SMTP authentication
    $mail->Username   = MAIN_MAIL;    //SMTP username
    $mail->Password   = PASSWORD_SMTP;                   //SMTP password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
    $mail->Port       = 465;//;587                              //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

    $recipients = [
        'jjorgess081@gmail.com' => 'Tocho Alfa',
        'jhernandezp1309@gmail.com' => 'SOCIO',
        'alan.garcia7161@gmail.com' => 'SOCIO',
        'contreras.ue@gmail.com' => 'SOCIO',
        'aldofourier12@gmail.com' => 'SOCIO',
    ];
    $mail->setFrom('adming@comercializadora-tocha.com', 'Comercializadora Tocha');
    foreach($recipients as $email => $name){
        $mail->addAddress($email, $name);
    }
    
    //Attachments    $filePath = __DIR__ . '/uploads/miarchivo.pdf'; archivos dentro de la misma estructura de tu proyecto, puedes hacerlo usando rutas relativas

    //Content
    $mail->isHTML(true);                                  //Set email format to HTML
    $mail->CharSet = 'UTF-8';
    $mail->Subject = 'Detalle de la Compra';
    $cuerpo = '<h3>Gracias por su compra</h3>';
    $cuerpo.='<p>El Id de su compra es <b>'.$idTransaccion.'</b></p>';
    $mail->Body    = $cuerpo;//utf8_decode($cuerpo);
    $mail->AltBody = 'Le enviamos los detalles de su compra';

    $mail->setLanguage('es','phpMailer/language/phpmailer.lang-es.php');
    $mail->send();
} catch(Exception $e){
    print_r("Message could not be sent. Mailer Error: {$mail->ErrorInfo}");
    exit;
}


/*
    $mail->addAttachment('/ruta/al/archivo/miarchivo.pdf');  // Agregar un archivo
    $mail->addAttachment('/ruta/al/archivo/imagen.jpg', 'imagen-nueva.jpg'); // Agregar una imagen con nombre personalizado

    $mail->addEmbeddedImage('/ruta/a/la/imagen.jpg', 'mi_imagen_cid');// Agregar la imagen embebida

    $mail->addAttachment('/ruta/al/archivo/miarchivo.pdf'); // Agregar archivo adjunto

    if(!$mail->send()) {// Enviar correo
        echo 'Error al enviar el correo: '.$mail->ErrorInfo;
    } else {
        echo 'Correo enviado con éxito!';
    } */
?>