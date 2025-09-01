<?php

require '../config/config.php';
require '../config/database.php';
$db = new Database();
$con = $db->conectar();

$json = file_get_contents('php://input');
$datos = json_decode($json, true);

print_r($datos);

if (is_array($datos)) {

    $id_transaccion = $datos['detalles']['id'];
    $total = $datos['detalles']['purchase_units'][0]['amount']['value'];
    $status = $datos['detalles']['status'];
    $fecha = $datos['detalles']['update_time'];
    $fecha_nueva = date('Y-m-d H:i:s', strtotime($fecha));
    $email = $datos['detalles']['payer']['email_address'];
    $id_cli = $datos['detalles']['payer']['payer_id'];

    $sql = $con->prepare("INSERT INTO compra (id_transaccion, fecha, status, email, id_cli, total) VALUES (?,?,?,?,?,?)");
    $sql->execute([$id_transaccion, $fecha_nueva, $status, $email, $id_cli, $total]);
    $id = $con->lastInsertId();
    if($id > 0){

        $productos = isset($_SESSION['carrito']['productos']) ? $_SESSION['carrito']['productos'] : null;

        if ($productos != null) {
            foreach ($productos as $clave => $cantidad) {
                $sql = $con->prepare("SELECT no_prod, nom_prod, pre_prod FROM producto WHERE no_prod=? AND cant_prod = 1");
                $sql->execute([$clave]);
                $row_prod = $sql->fetch(PDO::FETCH_ASSOC);
                $pre_prod= $row_prod['pre_prod'];
                $sql_insert=$con->prepare("INSERT INTO detalle_compra(id_compra, no_prod, nom_prod, pre_prod, cantidad)  VALUES(?,?,?,?,?)");
                $sql_insert->execute([$id, $clave, $row_prod['nom_prod'], $pre_prod, $cantidad]);
            }
        }
    unset($_SESSION['carrito']);
    }
}
