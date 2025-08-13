<?php 
    /*http://localhost/ecommerce-template/index.php*/
    require 'configuracion/config.php';
    require 'configuracion/Database.php';
    require 'procesos/clienteFunciones.php';
    $db = new Database();
    $instace = $db->conect();
    
    $token = generarToken();
    $_SESSION['token'] = $token;
    //print_r($_SESSION);
    $idCliente = $_SESSION['user_cliente'];

    $instruction = $instace->prepare("SELECT idTransaccion, fecha, status, total, modoPago FROM venta WHERE idCliente=? ORDER BY DATE(fecha) DESC");
    $instruction->execute([$idCliente]);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Compras</title>
    <link href="estilos/styles.css" rel="stylesheet" type="text/css">
</head>
<body>
<?php include 'menu.php'?>
<main>
    <h3>Mis Compras</h3>
    <?php while( $row = $sql->fetch(PDO::FETCH_ASSOC) ){ ?>
        <div>
            <ul><?php echo $row['fecha']; ?>
                <li>ID Transaction: <?php echo $row['idTransaccion']; ?></li>
                <li>Total: <?php echo $row['monto']; ?></li>           
            </ul>
            <a href="detalle-compra.php?orden=<?php echo $row['idTransaccion'];?>&token=<?php echo $token;?>" type="button">Ver Detalles</a>
        </div>
    <?php } ?>
</main>

</body>
</html>