<?php
session_start();

if(!isset($_SESSION['usu'])){
    header("Location: login.php");
    die();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Bienvenido</title>
</head>
<body>

    <h1>¡Bienvenido a Levadura Criminal!</h1>
    <p>Has iniciado sesión correctamente.</p>

</body>
</html>