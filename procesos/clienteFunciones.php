<?php
function esNulo(array $parametros){
    foreach($parametros as $parametro){
        if( strlen( trim($parametro) ) < 1 ){
            return true;
        }
    }
    return false;
}
function esMail($email){
    if( filter_var($email, FILTER_VALIDATE_EMAIL) ){
        return true;
    }
    return false;
}
function validaPassword($password,$repassword){
    if( strcmp($password,$repassword) === 0 ){
        return true;
    }
    return false;
}
function generarToken(){
    return md5( uniqid(mt_rand(),false) );
}
function registroCliente(array $datos, $con){
    $sql = $con->prepare("INSERT INTO clientes(nombres, apellidos, telefono, email, estatus, fecha_alta) VALUES(?,?,?,?,1,now())");
    if( $sql->execute($datos) ){
        return $con->lastInsertId();
    }
    return 0;
}
function registrarUsuario(array $datos, $con){
    $sql = $con->prepare("INSERT INTO usuarios(usuario,password,token,idCliente) VALUES(?,?,?,?)");
    if( $sql->execute($datos) ){
        return $con->lastInsertId();
    }
    return 0;
}
function usuarioExistente($usuario,$con){
    $sql = $con->prepare("SELECT id FROM usuarios WHERE usuario LIKE ? LIMIT 1");
    $sql->execute([$usuario]);
    if( $sql->fetchColumn() > 0){
        return true;
    }
    return false;
}
function emailExistente($email,$con){
    $sql = $con->prepare("SELECT id FROM clientes WHERE email LIKE ? LIMIT 1");
    $sql->execute([$email]);
    if( $sql->fetchColumn() > 0){
        return true;
    }
    return false;
}
function telExistente($telefono,$con){
    $sql = $con->prepare("SELECT id FROM clientes WHERE telefono LIKE ? LIMIT 1");
    $sql->execute([$telefono]);
    if( $sql->fetchColumn() > 0){
        return true;
    }
    return false;
}
function mensajes(array $errors){
    if( count($errors) > 0 ){
        echo '<div>';
        echo '<ul>';
        foreach($errors as $error){
            echo '<li>'.$error.'</li>';
        }
        echo '</ul>';
        echo '</div>';
    }
}
function validaToken($id,$token,$con){
    $msg = "";
    $sql = $con->prepare("SELECT id FROM usuarios WHERE id = ? AND token LIKE ? LIMIT 1");
    $sql->execute([$id,$token]); 
    if( $sql->fetchColumn() > 0){
        if( activarUsuario($id,$con) ){
            $msg = "Cuenta activada";
        }else{$msg = "Error al activar  la cuenta";}
    }else{
        $msg = "No existe el registro del Cliente";
    }
    return $msg;
}
function activarUsuario($id,$con){
    $sql = $con->prepare("UPDATE usuarios SET activacion=1, token='' WHERE id = ?");
    return $sql->execute([$id]);
}
function login_v2($usuario,$password,$con,$proceso){
    $sql = $con->prepare("SELECT id, usuario, password, idCliente FROM usuarios WHERE usuario LIKE ? LIMIT 1");
    $sql->execute([$usuario]);
    if( $row = $sql->fetch(PDO::FETCH_ASSOC) ){
        if( esActivo($usuario,$con) ){
            if( password_verify($password,$row['password']) ){
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['user_name'] = $row['usuario'];
                $_SESSION['user_cliente'] = $row['idCliente'];
                if( $proceso == 'pago' ){
                    header("Location: ventas.php");
                }else{
                    header("Location: index.php");
                }
                exit;
            }
        }else{
            return 'el usuario no ha sido activado';
        }
    }
    return 'El usuario y/o contraseña son incorrectos';
}
function login($usuario,$password,$con){
    $sql = $con->prepare("SELECT id, usuario, password FROM usuarios WHERE usuario LIKE ? LIMIT 1");
    $sql->execute([$usuario]);
    if( $row = $sql->fetch(PDO::FETCH_ASSOC) ){
        if( esActivo($usuario,$con) ){
            if( password_verify($password,$row['password']) ){
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['user_name'] = $row['usuario'];
                header("Location: index.php");
                exit;
            }
        }else{
            return 'el usuario no ha sido activado';
        }
    }
    return 'El usuario y/o contraseña son incorrectos';
}
function esActivo($usuario,$con){
    $sql = $con->prepare("SELECT activacion FROM usuarios WHERE usuario LIKE ? LIMIT 1");
    $sql->execute([$usuario]);
    $row = $sql->fetch(PDO::FETCH_ASSOC);
    if($row['activacion'] == 1){
        return true;
    }
    return false;
}
function solicitaPassword($user_id,$con){
    $token = generarToken();
    $sql = $con->prepare("UPDATE usuarios SET token_password=?, password_request=1 WHERE id=?");
    if( $sql->execute([$token,$user_id]) ){
        return $token;
    }
    return null;
}
function verificaRequestToken($user_id,$token,$con){
    $sql = $con->prepare("SELECT id FROM usuarios WHERE id=? AND token_password LIKE ? AND password_request=1 LIMIT 1");
    $sql->execute([$user_id,$token]);
    if( $sql->fetchColumn() > 0 ){
        return true;
    }
    return false;
}
function actualizaPassword($user_id,$password,$con){
    $sql = $con->prepare("UPDATE usuarios SET password=? , token_password = '', password_request=0 WHERE id=?");
    if( $sql->execute([$password,$user_id]) ){
        return true;
    }
    return false;
}
/*
SHOW COLUMNS FROM clientes;
+----------------+-------------+------+-----+---------+----------------+
| Field          | Type        | Null | Key | Default | Extra          |
+----------------+-------------+------+-----+---------+----------------+
| id             | int         | NO   | PRI | NULL    | auto_increment |
| nombres        | varchar(66) | YES  |     | NULL    |                |
| apellidos      | varchar(66) | YES  |     | NULL    |                |
| telefono       | varchar(12) | YES  |     | NULL    |                |
| email          | varchar(66) | YES  |     | NULL    |                |
| estatus        | tinyint     | YES  |     | NULL    |                |
| fecha_alta     | datetime    | YES  |     | NULL    |                |
| fecha_modifica | datetime    | YES  |     | NULL    |                |
| fecha_baja     | datetime    | YES  |     | NULL    |                |
+----------------+-------------+------+-----+---------+----------------+
9 rows in set (0.02 sec)

SHOW COLUMNS FROM compra;
+---------------+---------------+------+-----+---------+----------------+
| Field         | Type          | Null | Key | Default | Extra          |
+---------------+---------------+------+-----+---------+----------------+
| id            | int           | NO   | PRI | NULL    | auto_increment |
| idTransaccion | varchar(19)   | YES  |     | NULL    |                |
| fecha         | datetime      | YES  |     | NULL    |                |
| status        | varchar(19)   | YES  |     | NULL    |                |
| email         | varchar(33)   | YES  |     | NULL    |                |
| idCliente     | varchar(19)   | YES  |     | NULL    |                |
| total         | decimal(20,2) | YES  |     | NULL    |                |
+---------------+---------------+------+-----+---------+----------------+
7 rows in set (0.00 sec)

 SHOW COLUMNS FROM detalle_compra;
+------------+---------------+------+-----+---------+----------------+
| Field      | Type          | Null | Key | Default | Extra          |
+------------+---------------+------+-----+---------+----------------+
| id         | int           | NO   | PRI | NULL    | auto_increment |
| idCompra   | int           | YES  |     | NULL    |                |
| idProducto | int           | YES  |     | NULL    |                |
| nombre     | varchar(199)  | YES  |     | NULL    |                |
| precio     | decimal(10,2) | YES  |     | NULL    |                |
| cantidad   | int           | YES  |     | NULL    |                |
+------------+---------------+------+-----+---------+----------------+
6 rows in set (0.01 sec)

SHOW COLUMNS FROM productos;
+-------------+---------------+------+-----+---------+----------------+
| Field       | Type          | Null | Key | Default | Extra          |
+-------------+---------------+------+-----+---------+----------------+
| id          | int           | NO   | PRI | NULL    | auto_increment |
| nombre      | varchar(99)   | NO   |     | NULL    |                |
| descripcion | text          | YES  |     | NULL    |                |
| activo      | tinyint(1)    | YES  |     | 1       |                |
| material    | varchar(23)   | YES  |     | NULL    |                |
| costo       | decimal(10,2) | YES  |     | NULL    |                |
| precio      | decimal(10,2) | YES  |     | NULL    |                |
| descuento   | decimal(10,2) | YES  |     | NULL    |                |
+-------------+---------------+------+-----+---------+----------------+
8 rows in set (0.00 sec)

SHOW COLUMNS FROM usuarios;
+------------------+--------------+------+-----+---------+----------------+
| Field            | Type         | Null | Key | Default | Extra          |
+------------------+--------------+------+-----+---------+----------------+
| id               | int          | NO   | PRI | NULL    | auto_increment |
| usuario          | varchar(66)  | YES  |     | NULL    |                |
| password         | varchar(199) | YES  |     | NULL    |                |
| activacion       | int          | YES  |     | NULL    |                |
| token            | varchar(99)  | YES  |     | NULL    |                |
| token_password   | varchar(99)  | YES  |     | NULL    |                |
| password_request | int          | YES  |     | NULL    |                |
| idCliente        | int          | YES  |     | NULL    |                |
+------------------+--------------+------+-----+---------+----------------+
8 rows in set (0.00 sec)    131176Dann@$ 13176.aredrace$%
*/
?>