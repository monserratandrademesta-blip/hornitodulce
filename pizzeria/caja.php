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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Caja | Levadura Criminal</title>
    <link rel="stylesheet" href="css/caja.css">
</head>
<body>

    <div class="barra"></div>
    <div class="aviso">LEVADURA CRIMINAL · ÁREA EXCLUSIVA DEL PERSONAL</div>

    <header class="nav">
        <a class="marca" href="index.html">
            <div class="sello">LC</div>
            <div>
                <div class="nombre-marca">LEVADURA CRIMINAL</div>
                <div class="submarca">CAJA Y OPERACIONES</div>
            </div>
        </a>

        <nav class="enlaces">
            <a href="index.html">Inicio</a>
            <a href="index.html#menu">Menú</a>
            <a href="pedido.html">Pedidos web</a>
            <a href="services/usuario.php?req=logout">Cerrar sesión</a>
        </nav>
    </header>

    <main class="contenedor seccion">
        <p class="etiqueta">ÁREA DEL PERSONAL</p>
        <h1>La <span class="rosa">caja</span> está abierta.</h1>
        <p class="texto-suave">
            Administra las ventas y mantén cada pedido en movimiento.
        </p>

        <section class="estadisticas">
            <article class="estadistica">
                <span>Pedidos del día</span>
                <strong id="totalPedidos">0</strong>
            </article>

            <article class="estadistica">
                <span>Por preparar</span>
                <strong id="pendientes">0</strong>
            </article>

            <article class="estadistica">
                <span>Pedidos listos</span>
                <strong id="listos">0</strong>
            </article>
        </section>

        <section class="panel">
            <div class="encabezado-panel">
                <div>
                    <p class="etiqueta">COMANDAS</p>
                    <h2>Pedidos recientes</h2>
                </div>
                <span class="estado">Panel de pedidos</span>
            </div>

            <div class="herramientas">
                <input
                    type="search"
                    id="buscarPedido"
                    placeholder="Buscar por folio o cliente..."
                    aria-label="Buscar pedidos"
                >

                <button type="button" id="actualizarPedidos" class="btn">
                    Actualizar
                </button>
            </div>

            <div id="listaComandas">
                <p class="vacio">
                    Aquí aparecerán los pedidos cuando conectemos el sistema.
                </p>
            </div>
        </section>

        <section class="banda">
            <p class="etiqueta">EL EQUIPO HACE LA DIFERENCIA</p>
            <h2>Cada pizza cuenta.</h2>
            <p>
                Revisa cada comanda, cuida la preparación y entrega
                cada pedido con calidad.
            </p>
        </section>
    </main>

    <footer class="pie">
        <strong>LEVADURA CRIMINAL</strong>
        <p>CAJA Y OPERACIONES · MASA, QUESO Y REBELDÍA · 2026</p>
    </footer>

</body>
</html>