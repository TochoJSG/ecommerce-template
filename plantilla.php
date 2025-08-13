<?php 
require 'configuracion/config.php';
require 'configuracion/Database.php';
require 'procesos/clienteFunciones.php';
$db = new Database();
$instace = $db->conect();
$errors = [];
if( !empty($_POST) ){
    $nombres = trim( $_POST['nombres'] );
    $apellidos = trim( $_POST['apellidos'] );
    $telefono = trim( $_POST['telefono'] );
    $email = trim( $_POST['email'] );
    $usuario = trim( $_POST['usuario'] );
    $password = trim( $_POST['password'] );
    $repassword = trim( $_POST['repassword'] );

    if( esNulo([$nombres,$apellidos,$email,$telefono,$usuario,$password,$repassword]) ){
        $errors[] = "Deben llenarse todos los campos"; 
    }
    if( !esMail($email) ){
        $error[] = "El Correo Electronico no esta correcto";
    }
    if( !validaPassword($password,$repassword) ){
        $errors[] = "Las contraseñas no coinciden";
    }
    if( usuarioExistente($usuario,$instace) ){
        $error[] = "El negocio $usuario ya existe";
    }
    if( emailExistente($email,$instace) ){
        $errors[] = "El correo $email ya esta registrado";
    }
    if( telExistente($telefono,$instace) ){
        $errors[] = "El numero $telefono ya esta registrado";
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
<!--<div class="navbar">
    <a href="#" class="channel">
        </a>
    <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="index.php">About</a></li>
        <li><a class="active" href="ventas.php">
            Carrito <span id="items" class="carritoSpan">
        < ?php echo $num_items;?></span>
    </ul>
</div>-->
<main>
    <div class="container">
        
    </div>
</main>

</body>
</html>