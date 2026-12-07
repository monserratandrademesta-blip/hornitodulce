<?php
session_start();

if(!isset($_SESSION['pedido_exito'])){
    header("Location: index.php");
    die();
}

unset($_SESSION['pedido_exito']);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pedido realizado | Levadura Criminal</title>
    <link rel="stylesheet" href="css/estilo.css">
    <meta http-equiv="refresh" content="4;url=index.php">
</head>
<body>

<header class="nav">
    <a class="brand" href="index.php">
        <div class="brandmark">LC</div>
        <div>
            <div class="brandname">LEVADURA CRIMINAL</div>
            <div class="brandtag">PIZZA CON ACTITUD</div>
        </div>
    </a>

    <nav class="navlinks">
        <a href="index.php">Inicio</a>
        <a href="index.php#menu">Menú</a>
        <a href="pedido.php">Mi pedido</a>
    </nav>
</header>

<main>

    <section class="section">
        <div class="section-head">
            <div>
                <p class="kicker">¡GRACIAS POR TU COMPRA!</p>
                <h2>¡Pedido realizado con éxito!</h2>
                <p class="section-sub">
                    Tu pedido ha sido recibido. Gracias por elegir Levadura Criminal.
                </p>
                <p>En unos segundos regresarás al inicio.</p>
            </div>
        </div>
    </section>

</main>

<footer class="footer">
    <strong>LEVADURA CRIMINAL</strong>
    <p>PIZZA CON ACTITUD · HECHA EN MÉXICO · ©2026</p>
</footer>

</body>
</html>