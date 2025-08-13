<?php
require '../configuracion/config.php';
require '../configuracion/Database.php';

$db = new Database();
$instance = $db->conect();
$instanceSec = $db->conect();

$json = file_get_contents('php://input');
$datos = json_decode($json,true);

//echo '<pre>';
//print_r($datos);
//echo '</pre>';

if(is_array($datos)){
    //nuevo
    $idCliente = $_SESSION['user_cliente'];
    $sqlProd = $con->prepare("SELECT email FROM clientes WHERE id=? AND estatus=1");
    $sqlProd->execute([$clave]);
    $row_cliente = $sqlProd->fetch(PDO::FETCH_ASSOC);

    $idTransaccion = $datos['detalles']['id'];
    $monto = $datos['detalles']['purchase_units'][0]['amount']['value'];
    $status = $datos['detalles']['status'];
    $fecha = $datos['detalles']['update_time'];
    $fecha_nueva = date('Y-m-d H:i:s', strtotime($fecha));
    //$email = $datos['detalles']['payer']['email_address'];
    $email = $row_cliente['mail'];
    //$idCliente = $datos['detalles']['payer']['payer_id'];
    
    //include '../procesos/enviarCorreo.php';//Si hay orden de productos enviamos correo de detalles, pues ya hizo pago
    try{
        $instruction = $instance->prepare("INSERT INTO compra(idTransaccion,fecha,status,email,id_cliente,total) VALUES (?,?,?,?,?,?)");
        $instruction->execute([$idTransaccion,$fecha_nueva,$status,$email,$idCliente,$monto]);
        $id = $instance->lastInsertId();
    }catch(PDOException $e){
        error_log("Error al insertar compra: " . $e->getMessage());
        http_response_code(500);
        echo json_encode(['error' => 'Error en la base de datos.']);
        exit;
    }
    if($id > 0){
        $productos = isset($_SESSION['carrito']['productos'])? $_SESSION['carrito']['productos'] : null;
        
        $row_prod = array();//Evaluar
        if($productos != null){
            foreach($productos as $clave => $cantidad){
                $sentencia = $instanceSec->prepare("SELECT id, nombre, precio, descuento FROM productos WHERE id=? AND activo=1");//Agregar descuento
                $sentencia->execute([$clave]);
                $row_prod = $sentencia->fetch(PDO::FETCH_ASSOC);

                $precio = $row_prod['precio'];
                $descuento = $row_prod['descuento'];
                $precioFinal = $precio - (($precio * $descuento) / 100);
                
                $sql_insert = $instanceSec->prepare("INSERT INTO detalle_compra (id_compra, id_producto, nombre, precio, cantidad) VALUES (?,?,?,?,?)");
                $sql_insert->execute([$idTransaccion, $clave, $row_prod['nombre'],$precioFinal,$cantidad]);
            }
        }
        require 'registraMailer.php';
        $asunto = "<h4>Detalles del pedido</h4>";
        $cuerpo = "Compra exitosa";
        $cuerpo.="<p>El ID de su Compra es: <b>$idTransaccion</b></p>";
        $mailer = new Mailer();
        $mailer->enviarMail($email,$asunto,$cuerpo);
    }else{
        print_r("No se insertó la compra"); // Verifica que el $id sea válido
    }
    unset($_SESSION['carrito']);
    header("Location: pago-exitoso.php?key=$idTransaccion");
}
/*
DESCRIBE productos;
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
8 rows in set (0.06 sec)
mysql> SHOW COLUMNS FROM compra;
+----------------+---------------+------+-----+---------+-------+
| Field          | Type          | Null | Key | Default | Extra |
+----------------+---------------+------+-----+---------+-------+
| id             | int           | YES  |     | NULL    |       |
| id_transaccion | varchar(17)   | YES  |     | NULL    |       |
| fecha          | datetime      | YES  |     | NULL    |       |
| status         | varchar(19)   | YES  |     | NULL    |       |
| email          | varchar(33)   | YES  |     | NULL    |       |
| id_cliente     | varchar(17)   | YES  |     | NULL    |       |
| total          | decimal(20,2) | YES  |     | NULL    |       |
+----------------+---------------+------+-----+---------+-------+
7 rows in set (0.01 sec)

mysql> SHOW COLUMNS FROM detalle_compra;
+-------------+---------------+------+-----+---------+-------+
| Field       | Type          | Null | Key | Default | Extra |
+-------------+---------------+------+-----+---------+-------+
| id          | int           | YES  |     | NULL    |       |
| id_compra   | int           | YES  |     | NULL    |       |
| id_producto | int           | YES  |     | NULL    |       |
| nombre      | varchar(199)  | YES  |     | NULL    |       |
| precio      | decimal(10,2) | YES  |     | NULL    |       |
| cantidad    | int           | YES  |     | NULL    |       |
+-------------+---------------+------+-----+---------+-------+
*/
?>