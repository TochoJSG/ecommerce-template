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
                <div class="dropdown">
                    <button class="btn btn-success btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <?php echo $_SESSION['user_name'];?>
                    </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="compras.php">Mis Compras</a></li>
                    <li><a class="dropdown-item" href="logout.php">Salir</a></li>
                </ul>
                </div>    
            <?php }else{?>
                <li><a class="active btn-sm" href="login.php">Ingresar</a></li>
            <?php } ?>
        </li>
        </ul>
</div>