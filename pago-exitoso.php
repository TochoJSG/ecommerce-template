<?php
require 'configuracion/config.php';
require 'configuracion/Database.php';
$db = new Database();
$instance = $db->conect();
$instanceSec = $db->conect();

$idTransaccion = isset($_GET['key'])? $_GET['key']:'0';

//include 'procesos/enviarCorreo.php';

$error = '';

if($idTransaccion == ''){
    $error = 'Error al procesar la compra';
}else{
    $instruction = $instance->prepare("SELECT COUNT(id) FROM compra WHERE idTransaccion=? AND status=?");
    $instruction->execute([$idTransaccion,'COMPLETED']);
    $sqlDet = $instanceSec->prepare("SELECT nombre, precio, cantidad FROM detalle_compra WHERE idCompra=?");    
    
    if($instruction->fetchColumn() > 0){
        $instruction = $instance->prepare("SELECT id, fecha, email, total FROM compra WHERE idTransaccion=? AND status=? LIMIT 1");
        $instruction->execute([$idTransaccion,$idTransaccion]);//'COMPLETED']);//
        $row = $instruction->fetch(PDO::FETCH_ASSOC);

        $idCompra = $row['id'];
        $total = $row['total'];
        $fecha = $row['fecha'];

        $sqlDet->execute([$idCompra]);
    }else{
        $error = 'Error al comprobar la compra';
    }
}
unset($_SESSION['carrito']);
//session_destroy();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Carrito</title>
</head>
<body>
    <?php if(strlen($error)>0){ ?>
        <?php echo $error;?>
        <a href="index.php" type="button">Regresar a menu principal</a>
    <?php }else{ ?>
        <div>
            <h3>Pago Recibido exitosamente</h3>
        </div>
        <p>
            <b>FOLIO</b><?php echo $idTransaccion;?><br>
            <b>FECHA</b><?php echo $fecha;?><br>
            <b>TOTAL</b><?php echo MONEDA.$total;?><br>
        </p>
    <?php }?>
    
    <div class="contTable">
        <table class="tabla">
            <thead class="encabezado">
                <tr>
                    <th>Cantidad</th>
                    <th>Producto</th>
                    <th>Importe</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row_det = $sqlDet->fetch(PDO::FETCH_ASSOC)){
                    $importe = $row_det['precio'] * $row_det['cantidad'];
                ?>
                    <tr>
                        <td><?php echo $row_det['cantidad'];?></td>
                        <td><?php echo $row_det['nombre'];?></td>
                        <td><?php echo $importe;?></td>
                    </tr>
                <?php }?>
            </tbody>
</body>
</html>