<?php

    session_start();

    if(!isset($_SESSION['usu']) || $_SESSION['tipo'] != "empleado"){
        header("Location: login.php");
        die();
    }

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Caja | Levadura Criminal</title>
</head>
<body>

    <h1>Bienvenida, Mely</h1>

    <h2>Levadura Criminal</h2>

    <p>Panel de empleada.</p>

    <a href="index.php">Inicio</a>

    <br><br>

    <a href="services/usuario.php?req=logout">Cerrar sesión</a>

</body>
</html>