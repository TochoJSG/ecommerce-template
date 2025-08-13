<?php 
require 'configuracion/config.php';
require 'configuracion/Database.php';
require 'procesos/clienteFunciones.php';
$db = new Database();
$instace = $db->conect();

$proceso = isset($_GET['pago']) ? 'pago':'login';

$errors = [];
if( !empty($_POST) ){   
    $usuario = trim( $_POST['usuario'] );
    $password = trim( $_POST['password'] );
    $proceso = $_POST['proceso'] ?? 'login';
    if( esNulo([$usuario, $password]) ){
        $errors[] = "Deben llenarse todos los campos"; 
    }
    if( count($errors) == 0 ){
        $errors[] = login($usuario, $password, $instace);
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
    <link href="estilos/estilos_clientes.css" rel="stylesheet" type="text/css">
</head>
<body>

<div class="containerNeon">
    <div class="form">
        <img src="imagenes/b.png" class="user" alt="cargando...">
        <h2>Logeate</h2>
        <?php mensajes($errors);?>
        <form action="login.php" method="post"><!-- autocomplete="off"> -->
            <input type="hidden" name="proceso" value="<?php echo $proceso;?>" />
            <div class="inputBox">
                <input type="text" name="usuario" id="usuario" placeholder="Usuario" required/>
                <span id="validaUsuario"></span>
            </div>

            <div class="inputBox">
                <input type="text" name="password" id="password" placeholder="Contraseña" required/>
            </div>

            <p>¿Olvidaste tu Contraseña? <a href="recupera.php">Haz Click Aqui</a>

            <div class="inputBox">
                <button type="submit">Logearte</button>
            </div>

            <p>¿No tienes cuenta aún?, <a href="registro.php">Registrate</a></p>

        </form>
    </div>
</div>

</body>
</html>