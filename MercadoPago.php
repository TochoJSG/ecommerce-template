<?php
require 'configuracion/config.php';
require 'procesos/vendor/autoload.php';
/*codigo aisladdo para pruebas estaticas con Mercad Pago*/
MercadoPago\SDK::setAccessToken(TOKEN_MP);//token

$preference = new MercadoPago\Preference();

$item = new MercadoPago\Item();
$item->id = '0001';
$item->title = 'Producto';
$item->quantity = 1;
$item->unit_price = 150.00;
$item->currency_id = "MXN";

$preference->items = array($item);

$preference->back_urls = array(
    "success" => "http://localhost/ecommerce-template/detalles-pago-mp.php",
    "failure" => "http://localhost/ecommerce-template/fallo.php"
);

$preference->auto_return = "approved";
$preference->binary_mode = true;

$preference->save();

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title></title>
    <script src="https://sdk.mercadopago.com/js/v2"></script>
</head>
<body>
    <h4>Mercado Pago</h4>
    <div class="checkout-btn"></div>
    <script>
        const mp = new MercadoPago('',{//Public Key TEST-djdjijd
            locale:'es-MX'
        });
        mp.checkout({
            preference:{
                id:'<?php echo $preference->id;?>'
            },
            render:{
                container:'.checkout-btn',
                label:'Pagar con MP'
            }
        })
    </script>
</body>
</html>