<?php 
require 'configuracion/config.php';
require 'configuracion/Database.php';
$db = new Database();
$instance = $db->conect();

$productos = isset($_SESSION['carrito']['productos']) ? $_SESSION['carrito']['productos']:null;

//print_r($_SESSION);

$listaCarrito = array();

if($productos != null){
    foreach($productos as $clave=> $cantidad){
        $sentencia = $instance->prepare("SELECT id, nombre, precio, $cantidad AS cantidad, descuento FROM productos WHERE id=? AND activo=1");
        $sentencia->execute([$clave]);
        $listaCarrito[] = $sentencia->fetch(PDO::FETCH_ASSOC);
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
    <link href="estilos/styles2.css" rel="stylesheet" type="text/css">
    <script src="https://www.paypal.com/sdk/js?client-id=<?php echo ClientID;?>&currency=<?php echo CURRENCY;?>"></script>
    <script src="procesos/agregarProductos.js" type="text/javascript"></script>
    <script src="procesos/carrito.js" type="text/javascript"></script>
</head>
<body>
<div class="navbar">
    <a href="#" class="channel">
        </a>
    <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="index.php">About</a></li>
        <li><a class="active" href="ventas.php">
            Carrito <span id="items" class="carritoSpan">
        <?php echo $num_items;?></span>
    </ul>
</div>
<div class="contenedorVenta">
    <div id="paypal-button-container"></div>
    <?php /*if( isset($_SESSION['user_cliente'] ) ){?>
        <div id="paypal-button-container"></div>
    <?php }else{ ?>
        <a href="login.php?pago=">Logeate Para Comprar</a>
    <?php } */?>
    <div class="contTable">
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
                <?php if($listaCarrito == null){
                    echo '<tr><td colspan="5" class="text-center"><b>Lista Vacia</b></td></tr>';
                }else{
                    $total = 0;
                    foreach($listaCarrito as $producto){
                        $_id = $producto['id'];
                        $nombre = $producto['nombre'];
                        $precio = $producto['precio'];
                        $descuento = $producto['descuento'];
                        $cantidad = $producto['cantidad'];
                        $precioFinal = $precio - (($precio * $descuento) / 100);
                        $subtotal = $cantidad * $precioFinal;
                        $subtotal = $cantidad * $precio;
                        $total += $subtotal;
                ?>
                <tr>
                    <td><?php echo $nombre;?></td>
                    <td><?php echo MONEDA.number_format($precio,2,'.',',');?></td>
                    <td>
                        <input type="number" min="1" max="10" step="1" value="<?php echo $cantidad;?>" size="5" id="cantidad_<?php echo $id;?>" onchange="actualizaItems(<?php echo $_id; ?> , this.value )"/>
                    </td>
                    <td>
                        <div id="subtotal_<?php echo $_id;?>" name="subtotal[]">
                            <?php echo MONEDA.number_format($subtotal,2,'.',',');?>
                        </div>
                    </td>
                    <td>
                        <button id="btn-elimina" class="eliminar" type="button" onclick="eliminarItem(<?php echo $_id;?>);">Eliminar</button>
                    </td>
                </tr>
                
                <?php } ?>
                
                <tr>
                    <td colspan="3"></td>
                    <td colspan="2">
                        <p id="total" class="total">
                            <?php echo MONEDA.number_format($total,2,'.',',');?>
                        </p>
                    </td>
                </tr>

            </tbody>
            <?php } ?>
        </table>

        <div class="btn-pago">
            <?php if($listaCarrito != null){ ?>
                <button href="pago.php" type="button">Pagar</button>
            <?php }else{ ?>
                <h6>Comienza a Comprar =D</h6>
            <?php } ?>
        </div>
    </div>
</div>

<script>
    paypal.Buttons({
        style:{
            color:'blue',
            shape:'pill',
            label:'pay'
        },
        createOrder: function(data,actions){
            return actions.order.create({
                purchase_units:[{
                    amount:{
                        value:'<?php echo $total;?>',
                    }
                }]
            });
        },
        onApprove:function(data,actions){
            let url = 'servicios/captura.php';
            actions.order.capture().then(function(detalles){//return aqui envia a paypal
                
                return fetch(url,{
                    method:'POST',
                    body:JSON.stringify({detalles:detalles}),
                    headers:{'Content-Type': 'application/json'},
                    credentials: 'include'
                }).then(function(response){
                    window.location.href="pago-exitoso.php?key="+detalles['id'];
                }).catch(error=>{print_r("ele error en la peticion es: "+error);});
            });
        },
        onCancel:function(data){
            alert('Pago Cancelado');
            console.log(data);
        }
    }).render('#paypal-button-container');

</script>
 
</body>
</html>