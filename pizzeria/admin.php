<?php

    session_start();
    if(!isset($_SESSION['usu'])){
        header("refresh:0; url=login.php");
        die();
    }

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administración | Levadura Criminal</title>
    <link rel="stylesheet" href="css/admin.css">
</head>
<body>

    <header class="encabezado">
        <a href="index.html" class="logo">
            <span class="logo-icono">LC</span>
            <span>
                <strong>LEVADURA CRIMINAL</strong>
                <small>ADMINISTRACIÓN</small>
            </span>
        </a>

        <nav class="navegacion">
            <a href="index.html">Inicio</a>
            <a href="caja.php">Caja</a>
            <a href="pedido.html">Pedidos web</a>
            <a href="services/usuario.php?req=logout" class="salir">Cerrar sesión</a>
        </nav>
    </header>

    <main class="contenedor">

        <section class="bienvenida">
            <div>
                <p class="etiqueta">PANEL DE CONTROL</p>
                <h1>¡Qué onda, jefe!</h1>
                <p>Administra tu pizzería desde un solo lugar.</p>
            </div>
            <div class="sello">PIZZA<br>POWER!</div>
        </section>

        <section class="resumen">
            <article class="tarjeta tarjeta-rosa">
                <span class="tarjeta-icono">01</span>
                <p>Ventas del día</p>
                <h2 id="ventasDia">$0.00</h2>
                <small>Total registrado en caja</small>
            </article>

            <article class="tarjeta tarjeta-amarilla">
                <span class="tarjeta-icono">02</span>
                <p>Pedidos recibidos</p>
                <h2 id="pedidosTotales">0</h2>
                <small>Pedidos registrados</small>
            </article>

            <article class="tarjeta tarjeta-azul">
                <span class="tarjeta-icono">03</span>
                <p>Personal registrado</p>
                <h2 id="totalPersonal">0</h2>
                <small>Cuentas de trabajadores</small>
            </article>
        </section>

        <section class="seccion">
            <div class="titulo-seccion">
                <div>
                    <p class="etiqueta">HERRAMIENTAS</p>
                    <h2>Control del negocio</h2>
                </div>
            </div>

            <div class="herramientas">

                <a href="caja.php" class="herramienta">
                    <span class="herramienta-numero">01 / CAJA</span>
                    <h3>Ventas y comandas</h3>
                    <p>Consulta pedidos y gestiona las ventas del local.</p>
                    <span class="enlace">Abrir caja </span>
                </a>

                <a href="pedido.html" class="herramienta">
                    <span class="herramienta-numero">02 / INTERNET</span>
                    <h3>Pedidos en línea</h3>
                    <p>Revisa el flujo de pedidos realizados desde la web.</p>
                    <span class="enlace">Ver pedidos </span>
                </a>

                <a href="personal.html" class="herramienta">
                    <span class="herramienta-numero">03 / EQUIPO</span>
                    <h3>Personal</h3>
                    <p>Consulta y administra las cuentas de los trabajadores.</p>
                    <span class="enlace">Administrar personal </span>
                </a>

                <a href="reportes.html" class="herramienta">
                    <span class="herramienta-numero">04 / RESULTADOS</span>
                    <h3>Reportes</h3>
                    <p>Prepara consultas de ventas y actividad del negocio.</p>
                    <span class="enlace">Ver reportes </span>
                </a>

            </div>
        </section>

        <section class="nota">
            <span class="nota-icono">!</span>
            <div>
                <strong>Zona administrativa</strong>
                <p>Este panel está diseñado para el administrador. Las cifras se conectarán con los registros reales cuando implementemos la lógica y la base de datos.</p>
            </div>
        </section>

    </main>

    <footer class="pie">
        <p>LEVADURA CRIMINAL · LA MASA DEL DELITO, EL SABOR DE LA CALLE.</p>
    </footer>

</body>
</html>