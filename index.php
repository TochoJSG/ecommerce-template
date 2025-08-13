<?php 
    /*http://localhost/ecommerce-template/index.php*/
    require 'configuracion/config.php';
    require 'configuracion/Database.php';
    $db = new Database();
    $instace = $db->conect();

    $instruction = $instace->prepare("SELECT id, nombre, precio FROM productos WHERE activo=1");
    $instruction->execute();
    $res = $instruction->fetchAll(PDO::FETCH_ASSOC);

    //print_r($_SESSION);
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
    <!--<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <link href="css/all.min.css" rel="stylesheet">-->

</head>
<body>
<div class="navbar">
    <a href="#" class="channel"></a>
    <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="index.php">About</a></li>
        <li><a class="active" href="ventas.php">
            Carrito <span id="items" class="carritoSpan">
        <?php echo $num_items;?></span></a></li>
        <li>
            <?php if( isset($_SESSION['user_id']) ){?>
                <li><a href="login.php"><?php echo $_SESSION['user_name'];?></a></li>
            <?php }else{?>
                <li><a href="login.php">Ingresar</a></li>
            <?php } ?>
        </li>
    </ul>
</div>

<div class="box_neon">
	<div class="imgBxFifi">
		<img src="item.jpg"/>
	</div>
	<div class="content_fifi">
		<h2>Adming<br><span>Desarrollo
			</span></h2>
        <div class="btns">
        <a class="btn-a" href="detalles.php">Detalles</a>
        <a class="btn-b" href="agregar.php" onclick="agregarItem()">Agregar</a>
        </div>
	</div>
</div>

<?php foreach($res as $row){ ?>
    <div class="box_neon">
        <div class="imgBxFifi">
            <?php 
                $id = $row['id'];
                $image = "imagenes/productos/".$id."/principal.jpg";
                if(!file_exists($image)){
                    $image = "imagenes/no-img.png";
                }
            ?>
            <img src="<?php echo $image; ?>"/>
        </div>
        <div class="content_fifi">
            <h2><?php echo $row['nombre']?><br><span><?php echo number_format($row['precio'],2,'.',','); ?>
                </span></h2>
            <div class="btns">
            <a class="btn-a" href="detalles.php?id=<?php echo $row['id']; ?>&token=<?php echo hash_hmac('sha1',$row['id'], KEY_TOKEN); ?>">Detalles</a>
            
            <button class="btn-b" type="button" onclick="addProduct( <?php echo $row['id'];?> , '<?php echo hash_hmac('sha1', $row['id'], KEY_TOKEN);?>' );">Agregar</button>

           </div>
        </div>
    </div>
<?php } ?>

</body>
</html>