<?php 
require 'configuracion/config.php';
require 'configuracion/Database.php';
require 'procesos/clienteFunciones.php';
$db = new Database();
$instace = $db->conect();
$errors = [];
if( !empty($_POST) ){
    $email = trim( $_POST['email'] );

    if( esNulo([$email]) ){
        $errors[] = "Deben llenarse todos los campos"; 
    }
    if( !esMail($email) ){
        $error[] = "El Correo Electronico no esta correcto";
    }
    if( count($errors) == 0 ){
        if( emailExistente($email,$instace) ){
            $sql = $instace->prepare("SELECT usuarios.id, clientes.id, clientes.nombres FROM usuarios INNER JOIN clientes ON usuarios.id = clientes.id WHERE clientes.email LIKE ? LIMIT 1");
            $sql->execute([$email]);
            $row = $sql->fetch(PDO::FETCH_ASSOC);
            $user_id = $row['id'];
            $nombres = $row['nombres'];

            $token = solicitaPassword($user_id, $instace);
            if($token){
                require 'procesos/registraMailer.php';
                $mailer = new Mailer();
                $url = 'http://localhost/ecommerce-template-v2/reset-pass.php?id='.$user_id.'&token='.$token;
                $asunto = "Recuperar Contraseña - Comercializadora Tocha";
                $cuerpo = "Estimad@ $nombres : <br> Si solicitaste el cambio de contraseña, Da click en el siguinete enlace <a href='$url'> $url </a>";
                $cuerpo.="<br>Si no lo solicitaste ignora el mensaje.";

                if( $mailer->enviarMail($email,$asunto,$cuerpo) ){
                    echo "<h2>Correo Enviado</h2>";
                    echo "<br><p>Se envio un correo a la direccion $email para reestablecer la contraseña</p>";
                    exit;
                }
            }
        }else{
            $errors[] = "No existe una cuenta asociada a esta direccion de correo electronico.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Carrito</title>
    <link href="estilos/styles.css" rel="stylesheet" type="text/css">
</head>
<body style="background:#fff;">
<main>
    <div class="container">
        <h3>Recuperar contraseña</h3>
        <?php mensajes($errors);?>
        <form action="recupera.php" method="post">
            <div>
                <label>Usuario</label>
                <input type="email" name="email" id="email" placeholder="Correo Electronico" required>
            </div>
            <div>
                <button type="submit">Logearte</button>
            </div>
            <div>
                <a href="registro.php">¿No tienes cuenta aún?, registrate</a>
            </div>
        </form>
    </div>
</main>

</body>
</html>