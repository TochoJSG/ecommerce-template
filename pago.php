<?php 
require 'configuracion/config.php';
require 'configuracion/Database.php';
require 'procesos/vendor/autoload.php';

/*Nota importante, esta pagina esta aislado del resto del sitio, MP no esta probado aún*/
MercadoPago\SDK::setAccessToken(TOKEN_MP);//Integrar proceso de MP a paypal
$preference = new MercadoPago\Preference();
$productos_mp = array();

$db = new Database();
$instance = $db->conect();

$productos = isset($_SESSION['carrito']['productos']) ? $_SESSION['carrito']['productos']:null;
$listaCarrito = array();
if($productos != null){
    foreach($productos as $clave=> $cantidad){
        $sentencia = $instance->prepare("SELECT id, nombre, precio, $cantidad AS cantidad, descuento FROM productos WHERE id=? AND activo=1");
        $sentencia->execute([$clave]);
        $listaCarrito[] = $sentencia->fetch(PDO::FETCH_ASSOC);
    }
}else{
    header("Location:index.php");
    exit;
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
    <script src="https://sdk.mercadopago.com/js/v2"></script>
    <script src="procesos/agregarProductos.js"></script>
    <script src="" type="text/javascript"></script>
</head>
<body>
    <div class="navbar">
		<a href="#" class="channel">
			</a>
		<ul>
			<li><a href="#">Home</a></li>
			<li><a href="#">About</a></li>
			<li><a href="#">Services</a></li>
			<li><a href="#">Portfolio</a></li>
			<li><a class="active" href="carrito.php">Carrito</a></li>
		</ul>
	</div>
<div class="contenedorVenta">
    <div>
        <div id="paypal-button-container"></div>
        <div class="checkout-btn"></div>
    </div>

    <div class="contTable">
        <table class="tabla">
            <thead class="encabezado">
                <tr>
                    <th>Producto</th>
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

                        $item = new MercadoPago\Item();
                        $item->id = $_id;
                        $item->title = $nombre;
                        $item->quantity = $cantidad;
                        $item->unit_price = $precioFinal;
                        $item->currency_id = "MXN";
                        array_push($productos_mp,$item);
                        unset($item);
                ?>
                <tr>
                    <td><?php echo $nombre;?></td>
                    <td>
                        <div id="subtotal_<?php echo $_id;?>" name="subtotal[]">
                            <?php echo MONEDA.number_format($subtotal,2,'.',',');?>
                        </div>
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
            <button>Pagar</button>
        </div>
    </div>
</div>
<?php 
    $preference->items = $productos_mp;
    $preference->back_urls = array(
        "success" => "http://localhost/ecommerce-template/detalles-pago-mp.php",
        "failure" => "http://localhost/ecommerce-template/fallo.php"
    );
    $preference->auto_return = "approved";
    $preference->binary_mode = true;

    $preference->save();
?>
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
                        value:<?php echo $total;?>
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

    const mp = new MercadoPago('',{//Public Key TEST-djdjijd
        locale:'es-MX'
    });
    mp.checkout({
        preference:{
            id:'<?php echo $preference->id;?>'
        },
        render:{
            container:'.checkout-btn',
            label:'Pagar con MercadoPago'
        }
    })
</script>
</body>
</html>