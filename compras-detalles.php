<?php
require 'configuracion/config.php';
require 'configuracion/Database.php';
require 'procesos/clienteFunciones.php';

$token_session = $_SESSION['token'];
$orden = $_GET['orden'] ?? null;
$token = $_GET['token'] ?? null;

if( $orden == null || $token == null || $token != $token_session ){
    header("Location: compras.php");
    exit;
}

$db = new Database();
$con = $db->conect();

$sqlCompra = $con->prepare("SELECT id, idTransaccion,fecha, monto FROM venta WHERE idTransaccion=? LIMIT 1");
$sqlCompra->execute([$orden]);
$rowCompra = $sqlCompra->fetch(PDO::FETCH_ASSOC);
$idCompra = $rowCompra['id'];

$fecha = new Datetime();
$fecha = $fecha->format('d/m/Y H:i:s');

$sqlDetalle = $con->prepare("SELECT id, nombre, precio cantidad FROM detalle_venta WHERE idVenta=?");
$sqlDetalle->execute([$idCompra]);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Carrito</title>
    <link href="estilos/styles.css" rel="stylesheet" type="text/css">
    <script src="https://www.paypal.com/sdk/js?client-id=AePSuNvOZ6eB_tzLeYE-w1Q61pQ7EEA7zpA1TMEtelXiwrUEO-gT_5XqgtDAjx8j9b_-a0Rw1F3-iwbb&currency=MXN"></script>
    <script src="procesos/agregarProductos.js" type="text/javascript"></script>
</head>
<body>
<?php include 'menu.php'?>
<main>
    <h3>Mis Compras</h3>
    <?php while( $row = $sql->fetch(PDO::FETCH_ASSOC) ){ ?>
        <div>
            <ul><?php echo $fecha; ?>
                <li>ID Transaction: <?php echo $row['idTransaccion']; ?></li>
                <li>Total: <?php echo $row['monto']; ?></li>           
            </ul>
            <a href="detalle-compra.php?orden=<?php echo $row['idTransaccion'];?>&token=<?php echo $token;?>" type="button">Ver Detalles</a>
        </div>


        <table class="tabla">
            <thead class="encabezado">
                <tr>
                    <th>Producto</th>
                    <th>Precio</th>
                    <th>Cantidad</th>
                    <th>Subtotal</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $sqlDetalle->fetch(PDO::FETCH_ASSOC) ){
                    $producto = $row['producto']; 
                    $precio = $row['precio']; 
                    $cantidad = $row['cantidad'];    
                    $subtotal = $precio * $cantidad; 
                ?>
                <tr id="lista_productos">
                    <td id="nombreProducto" data-label="Producto"><?php echo $producto;?></td>
                    <td id="precioUnitario" data-label="Precio"><?php echo MONEDA.number_format($precio,2,'.',',');?></td>
                    <td id="catidadProducto" data-label="Cantidad"><?php echo $cantidad;?></td>
                    <td data-label="Subtotal"><?php echo $subtotal;?></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    <?php } ?>
</main>

</body>
</html>