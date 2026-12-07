<?php
session_start();
if(isset($_POST['id'])){
    $id = $_POST['id'];
    if(!isset($_SESSION['carrito'])){
        $_SESSION['carrito'] = [];
    }
    if($id == "pepperoni"){
        $nombre = "La Pepperoni";
        $precio = 149;
    }
    elseif($id == "hawaiana"){
        $nombre = "La Hawaiana";
        $precio = 159;
    }
    elseif($id == "queso"){
        $nombre = "Quattro Formaggi";
        $precio = 169;
    }
    if(isset($_SESSION['carrito'][$id])){
        $_SESSION['carrito'][$id]['cantidad']++;
    }
    else{
        $_SESSION['carrito'][$id] = [
            'nombre' => $nombre,
            'precio' => $precio,
            'cantidad' => 1
        ];
    }
    $_SESSION['mensaje'] = $nombre . " se agregó a tu pedido.";
}
header("Location: ../index.php#menu");
die();
?>