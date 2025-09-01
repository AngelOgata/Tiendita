<?php

require '../config/config.php';
require '../config/database.php';

if (isset($_POST['action'])) {

    $action = $_POST['action'];
    $no_prod = isset($_POST['no_prod']) ? $_POST['no_prod'] : 0;

    if ($action == 'agregar') {
        $cantidad = isset($_POST['cantidad']) ? $_POST['cantidad'] : 0;
        $respuesta = agregar($no_prod, $cantidad);
        if ($respuesta > 0) {
            $datos['ok'] = true;
        } else {
            $datos['ok'] = false;
        }
        $datos['sub'] = MONEDA . number_format($respuesta, 2, '.', ',');
    }else if ($action=='eliminar'){
      $datos['ok']=  eliminar($no_prod);
    }
    else {
        $datos['ok'] = false;
    }
} else {
    $datos['ok'] = false;
}

echo json_encode($datos);

function agregar($no_prod, $cantidad)
{

    $res = 0;
    if ($no_prod > 0 && $cantidad > 0 && is_numeric(($cantidad))) {
        if (isset($_SESSION['carrito']['productos'][$no_prod])) {
            $_SESSION['carrito']['productos'][$no_prod] = $cantidad;


            $db = new  Database();
            $con = $db->conectar();
            $sql = $con->prepare("SELECT pre_prod FROM producto WHERE no_prod=? AND cant_prod = 1");
            $sql->execute([$no_prod]);
            $row = $sql->fetch(PDO::FETCH_ASSOC);
            $precio = $row['pre_prod'];
            $res = $cantidad * $precio;

            return $res;
        }
    } else {
        return $res;
    }
}

function eliminar($no_prod){
    if($no_prod>0){
        if (isset($_SESSION['carrito']['productos'][$no_prod])){
            unset($_SESSION['carrito']['productos'][$no_prod]);
            return true; 
        }else{
            return false;
        }
    }
}