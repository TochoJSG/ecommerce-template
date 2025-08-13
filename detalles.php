<?php 
    require 'configuracion/config.php';
    require 'configuracion/Database.php';
    $db = new Database();
    $instance = $db->conect();

    $id = isset($_GET['id'])? $_GET['id']: '';
    $token = isset($_GET['token'])? $_GET['token']:'';

    if($id == '' || $token == ''){
        echo 'Hubo un error al traer los datos';
        exit;
    }else{
        $token_tmp = hash_hmac('sha1',$id,KEY_TOKEN);

        if($token == $token_tmp){
            $instruction = $instance->prepare('SELECT COUNT(id) FROM productos WHERE id=? AND activo=1');
            $instruction->execute([$id]);

            if($instruction->fetchColumn() > 0){
                $instruction = $instance->prepare('SELECT nombre, precio, descripcion, descuento FROM productos WHERE id=? AND activo=1 LIMIT 1');
                $instruction->execute([$id]);
                $row = $instruction->fetch(PDO::FETCH_ASSOC);
                $nombre = $row['nombre'];
                $precio = $row['precio'];
                $descripcion = $row['descripcion'];
                $descuento = $row['descuento'];//Agregar aconsulta luego de alterar tabla
                $precioFinal = $precio - (($precio * $descuento)/100);
                $pathToImgs = 'imagenes/productos/'.$id.'/';
                $pathImg = $pathToImgs.'principal.jpg';

                if(!file_exists($pathImg)){
                    $pathImg = 'imagenes/no-img.png';
                }

                $imagenes = array();
                if(file_exists($pathToImgs)){
                    $dir = dir($pathToImgs);

                    while(($archivo = $dir->read()) != false){
                        if($archivo != 'principal.jpg' && ((strpos($archivo,'jpg')) || (strpos($archivo,'jpeg')) || (strpos($archivo,'png') ) ) ){
                            $imagenes[] = $pathToImgs.$archivo;
                        }
                    }//Cierra While
                    $dir->close();
                }
        }else{
            echo 'No pudimos traer la infromacion del producto';
            exit;
        }
    }else{
        echo 'Estamos experimentando fallos tecnicos, no se hallaron los detalles';
        exit;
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
    <link href="estilos/styles.css" rel="stylesheet" type="text/css">
    <script src="https://www.paypal.com/sdk/js?client-id=AePSuNvOZ6eB_tzLeYE-w1Q61pQ7EEA7zpA1TMEtelXiwrUEO-gT_5XqgtDAjx8j9b_-a0Rw1F3-iwbb&currency=MXN"></script>
    <script src="procesos/agregarProductos.js" type="text/javascript"></script>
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

<div class="contenedor">
    <div class="carrusel">
    <?php /*<img src="<?php echo $pathToImgs; ?>" alt="cargando..."/>*/?>
        <?php foreach($imagenes as $img){ ?>
            <img src="<?php echo $img; ?>" alt="cargando..."/>
        <?php }?>
    </div>
    <div class="contenido">
        <h2><?php echo $nombre; ?></h2>
        <?php if($descuento > 0 ) { ?>
            <span><del><?php echo MONEDA.number_format($precio,2,'.',','); ?></del> -<?php echo $descuento; ?>% PAGAS <?php echo MONEDA.number_format($precioFinal,2,'.',',');?></span>
            <?php }else{ ?>
            <span><?php echo MONEDA.number_format($precio,2,'.',','); ?></span>
        <?php } ?>
        <!--<span><?php /*echo MONEDA.number_format($precio,2,'.',',');*/ ?></span>Quitar esto-->
        <p><?php echo $descripcion;?></p>
        <div class="btns">
            <button type="button">Comprar</button>
            <button class="btn-b" type="button" onclick="addProduct(<?php echo $id;?>,<?php echo hash_hmac('sha1',$id,KEY_TOKEN);?>)">Agregar</button>
        </div>
    </div>
</div>

</body>
</html>