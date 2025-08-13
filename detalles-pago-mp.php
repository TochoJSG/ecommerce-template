<?php
require 'configuracion/config.php';
$payment = $_GET['payment_id'];
$status = $_GET['status'];
$paymentType = $_GET['payment_type'];
$orderId = $_GET['merchant_order_id'];

echo "<h4>Pago Exitoso</h4>";

echo $payment.'<br>';
echo $status.'<br>';
echo $paymentType.'<br>';
echo $orderId.'<br>';

unset($_SESSION['carrito']);
?>