<?php 

define("CLIENT_ID", "ATYrXXMSXfhdnldMP990STheCXeKicJHNdfznru9KAprLrFpSOe2UZLQxUSpXJg89xByPFoho80foxY3");
define("CURRENCY", "MXN");
define("KEY_TOKEN", "APR.wqc-354*");
define("MONEDA", "$");

session_start();
$num_car=0;
if(isset ($_SESSION['carrito']['productos'])){
    $num_car= count ($_SESSION['carrito']['productos']);
}
?>