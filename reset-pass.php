<?php 
require 'configuracion/config.php';
require 'configuracion/Database.php';
require 'procesos/clienteFunciones.php';

$user_id = $_GET['id'] ?? $_POST['user_id'] ?? '';   //isset($_GET['id']) ? $_GET['id'] : '';
$token = $_GET['token'] ?? $_POST['token'] ?? '';

if( $user_id == '' || $token == '' ){
    header("Location: index.php");
    exit;
}

$db = new Database();
$instace = $db->conect();
$errors = [];

if( !verificaRequestToken($user_id,$token,$instace)){
    echo "No se pudo verificar la información";
    exit;
}

if( !empty($_POST) ){
    $password = trim( $_POST['password'] );
    $repassword = trim( $_POST['repassword'] );

    if( esNulo([$user_id,$token,$password,$repassword]) ){
        $errors[] = "Deben llenarse todos los campos"; 
    }
    if( !validaPassword($password,$repassword) ){
        $errors[] = "Las contraseñas no coinciden";
    }
    if(count($errors) == 0){
        $pass_hash = password_hash($password, PASSWORD_DEFAULT);
        if( actualizaPassword($user_id,$pass_hash,$instace) ){
            echo "Contraseña modificada<br><a href='login.php'>Iniciar Sesion</a>";
            exit;
        }else{
            $errors[] = "Error al modificar la Contraseña, intentalo nuevamente";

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
        <h3>Cambia tu Contraseña</h3>
        <?php mensajes($errors);?>
        <form action="reset-pass.php" method="post">
            <input type="hidden" name="user_id" id="user_id" value="<?= $user_id;?>"/>
            <input type="hidden" name="token" id="token" value="<?= $token;?>"/>
            <div>
                <label>Nueva Contraseña</label>
                <input type="password" name="password" id="password" placeholder="Ingresa la nueva contraseña" required>
            </div>
            <div>
                <label>Confirmar Contraseña</label>
                <input type="repassword" name="repassword" id="repassword" placeholder="Reitera la nueva contraseña" required>
            </div>
            <div>
                <button type="submit">Reestablecer</button>
            </div>
            <div>
                <a href="login.php">Logeate ahora</a>
            </div>
        </form>
    </div>
</main>

</body>
</html>