<?php
require 'configuracion/config.php';
require 'configuracion/Database.php';
require 'procesos/clienteFunciones.php';

$id = isset($_GET['id']) ? $_GET['id'] : '';
$token = isset($_GET['token']) ? $_GET['token'] : '';

if($id == '' || $token == ''){
    header("Location index.php");
    exit;
}
$db = new Database();
$instance = $db->conect();

echo validaToken($id,$token,$instance);
?>