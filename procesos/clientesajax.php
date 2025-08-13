<?php 
require_once '../configuracion/Database.php';
require_once 'clienteFunciones.php'; 

$datos = [];

if( isset($_POST['action']) ){
    $action = $_POST['action'];
    $db = new Database();
    $instace = $db->conect();
    if($action == 'existeUsuario'){  
        $datos['ok'] = usuarioExistente($_POST['usuario'],$instace);
    }elseif($action == 'existeEmail'){
        $datos['ok'] = emailExistente($_POST['email'],$instace);
    }
}

echo json_encode($datos);