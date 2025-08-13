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
    if( count($errors) == 0 ){
        $id = registroCliente([$nombres,$apellidos,$telefono,$email], $instace);
        if($id > 0){
            require 'procesos/registraMailer.php';
            $mailer = new Mailer();
            $token = generarToken();
            $pass_hash = password_hash($password, PASSWORD_DEFAULT);      
            $idUsuario = registrarUsuario([$usuario,$pass_hash,$token,$id], $instace);
            if( $idUsuario > 0 ){ 
                $url = 'http://localhost/ecommerce-template-v2/activa-cliente.php?id='.$idUsuario.'&token='.$token;
                $asunto = "Activa tu Cuenta - Comercializadora Tocha";
                $cuerpo = "Gracias por registrarte $nombres : <br> Da click en el siguinete enlace por favor <a href='$url'> Activar Cuenta</a>";
            
                if( $mailer->enviarMail($email,$asunto,$cuerpo) ){
                    echo "Enviamos a su correo $email un mensaje para validar que le pertenece";
                    exit;
                }
            }else{$error[] = 'Error al registrar Usuario';}
        }else{
            $errors[] = 'Error a registrar Cliente';
        }
    }else{
        mensajes($errors);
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
<body style="background:#fff;">

<section>
    <div class="containerSU">
        <div class="formContent">
			<h2>Usa tu usuario en nuetra App</h2>
			<p>Registarte para acceso a promociones especiales</p>
			<a href="#" onclick="alert('Proximamente')">Descarga de Playstore</a>
		</div>
        <div class="logIn">
            <h2>Registrate</h2>
            <?php mensajes($errors);?>
            <form action="registro.php" method="post"><!-- autocomplete="off"> -->
                <div>
                    <label for="nombres">Nombres</label>
                    <input type="text" name="nombres" id="nombres" required/>
                </div>

                <div>
                    <label for="apellidos">Apellidos</label>
                    <input type="text" name="apellidos" id="apellidos" required/>
                </div>

                <div>
                    <label for="telefono">Telefono</label>
                    <input type="text" name="telefono" id="telefono" required/>
                </div>

                <div>
                    <label for="email">Email</label>
                    <input type="text" name="email" id="email" required/>
                    <span id="validaEmail"></span>
                </div>

                <div>
                    <label for="usuario">Usuario</label>
                    <input type="text" name="usuario" id="usuario" required/>
                    <span id="validaUsuario"></span>
                </div>

                <div>
                    <label for="password">Contraseña</label>
                    <input type="text" name="password" id="password" required/>
                </div>

                <div>
                    <label for="repassword">Repetir Contraseña</label>
                    <input type="text" name="repassword" id="repassword" required/>
                </div>

                <button type="submit">Registrar</button>
                
                <div>
                    ¿Ya tines una Cuenta? <a href="login.php">Logeate Aqui</a>
                </div>
            </form>
        </div>
    </div>
</section>
<script>
    let txtUsuario = document.getElementById('usuario');
    txtUsuario.addEventListener("blur",function(){
        existeUsuario(txtUsuario.value)
    },false)

    let txtEmail = document.getElementById('email');
    txtEmail.addEventListener("blur",function(){
        existeEmail(txtEmail.value)
    },false)

    function existeUsuario(usuario){
        let url = "procesos/clientesajax.php";
        let formData = new FormData();
        formData.append("action","existeUsuario");
        formData.append("usuario",usuario);
        fetch(url,{
            method:'POST',
            body: formData
        })
        .then(response=>response.json() )
        .then(data=>{
            if(data.ok){
                document.getElementById('usuario').value = '';
                document.getElementById('validaUsuario').innerHTML = 'Usuario No Disponible';
            }else{
                document.getElementById('validaUsuario').innerHTML = '';
            }
        })
    }
    function existeEmail(email){
        let url = "procesos/clientesajax.php";
        let formData = new FormData();
        formData.append("action","existeEmail");
        formData.append("email",email);
        fetch(url,{
            method:'POST',
            body: formData
        })
        .then(response=>response.json() )
        .then(data=>{
            if(data.ok){
                document.getElementById('email').value = '';
                document.getElementById('validaEmail').innerHTML = 'Email No Disponible';
            }else{
                document.getElementById('validaEmail').innerHTML = '';
            }
        })
    }

</script>
</body>
</html>