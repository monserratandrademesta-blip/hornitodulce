<?php

    session_start();

    if(!isset($_SESSION['usu']) || $_SESSION['tipo'] != "admin"){
        header("Location: login.php");
        die();
    }

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administración | Levadura Criminal</title>
</head>
<body>

    <header>
        <a href="index.php">LEVADURA CRIMINAL - ADMINISTRACIÓN</a>

        <nav>
            <a href="index.php">Inicio</a>
            <a href="caja.php">Caja</a>
            <a href="pedido.php">Pedidos web</a>
            <a href="services/usuario.php?req=logout">Cerrar sesión</a>
        </nav>
    </header>

    <main>

        <section>
            <p>PANEL DE CONTROL</p>
            <h1>¡Qué onda, jefe!</h1>
            <p>Administra tu pizzería desde un solo lugar.</p>
        </section>

        <section>

            <article>
                <p>Ventas del día</p>
                <h2>$0.00</h2>
                <small>Total registrado en caja</small>
            </article>

            <article>
                <p>Pedidos recibidos</p>
                <h2>0</h2>
                <small>Pedidos registrados</small>
            </article>

            <article>
                <p>Personal registrado</p>
                <h2>0</h2>
                <small>Cuentas de trabajadores</small>
            </article>

        </section>

        <section>
            <h2>Control del negocio</h2>

            <div>

                <a href="caja.php">
                    <h3>Ventas y comandas</h3>
                    <p>Consulta pedidos y gestiona las ventas del local.</p>
                </a>

                <a href="pedido.html">
                    <h3>Pedidos en línea</h3>
                    <p>Revisa los pedidos realizados desde la web.</p>
                </a>

                <a href="personal.html">
                    <h3>Personal</h3>
                    <p>Consulta y administra las cuentas de los trabajadores.</p>
                </a>

                <a href="reportes.html">
                    <h3>Reportes</h3>
                    <p>Prepara consultas de ventas y actividad del negocio.</p>
                </a>

            </div>
        </section>

        <section>
            <h3>Zona administrativa</h3>
            <p>Este panel está diseñado para el administrador. Las cifras se conectarán con los registros reales cuando implementemos la lógica y la base de datos.</p>
        </section>

    </main>

    <footer>
        <p>LEVADURA CRIMINAL · LA MASA DEL DELITO, EL SABOR DE LA CALLE.</p>
    </footer>

</body>
</html>