<?php
session_start();

if(isset($_POST['id'])){

    $id = $_POST['id'];

    if(isset($_SESSION['carrito'][$id])){

        unset($_SESSION['carrito'][$id]);

        $_SESSION['mensaje'] = "La pizza se eliminó de tu pedido.";
    }
}

header("Location: ../pedido.php");
die();
?>