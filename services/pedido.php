<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../pedido.php');
    die();
}

$nombre       = trim($_POST['nombre'] ?? '');
$direccion    = trim($_POST['direccion'] ?? '');
$telefono     = trim($_POST['telefono'] ?? '');
$indicaciones = trim($_POST['indicaciones'] ?? '');

if ($nombre === '' || $direccion === '' || $telefono === '') {
    header('Location: ../rechazado.php');
    die();
}

$_SESSION['pedido'] = [
    'nombre'       => $nombre,
    'direccion'    => $direccion,
    'telefono'     => $telefono,
    'indicaciones' => $indicaciones,
];

$_SESSION['mensaje'] = "¡Tu pedido está en proceso! Gracias por elegirnos.";
header('Location: ../pedido.php');
die();

?>