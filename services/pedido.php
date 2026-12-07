<?php
session_start();

$nombre = $_POST['nombre'];
$direccion = $_POST['direccion'];
$telefono = $_POST['telefono'];
$indicaciones = $_POST['indicaciones'];

if($nombre == "" || $direccion == "" || $telefono == ""){

    header("refresh:0; url=../rechazado.php");
    die();

}

$_SESSION['pedido'] = [
    'nombre' => $nombre,
    'direccion' => $direccion,
    'telefono' => $telefono,
    'indicaciones' => $indicaciones
];

unset($_SESSION['carrito']);

$_SESSION['pedido_exito'] = "si";

header("refresh:0; url=../exito.php");
die();

?>