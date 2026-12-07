<?php
session_start();
$total = 0;

$mensaje = "";

if(isset($_SESSION['mensaje'])){
    $mensaje = $_SESSION['mensaje'];
    unset($_SESSION['mensaje']);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>.:: MI PEDIDO ::.</title>
    <link rel="stylesheet" href="css/pedido.css">
</head>
<body>
    <header class="nav">
        <a href="index.php" class="brand">
            <span class="brandmark">LC</span>
            <span class="brandname">LEVADURA CRIMINAL</span>
            <span class="brandtag">PIZZA CON ACTITUD</span>
        </a>
        <nav class="navlinks">
            <a href="index.php">Inicio</a>
            <a href="index.php#menu">Menú</a>
            <a href="index.php#historia">La historia</a>
            <a href="pedido.php">Mi pedido</a>
        </nav>
    </header>

    <main class="pedido-page">

        <?php if($mensaje != ""): ?>
            <p class="mensaje-carrito">
                <?php echo htmlspecialchars($mensaje); ?>
            </p>
        <?php endif; ?>

        <section class="pedido-intro">
            <p class="kicker">¡DEL HORNO A TU CASA!</p>
            <h1>Arma tu pedido.</h1>
            <p>Elige tus pizzas, dinos dónde entregarlas y deja que nosotros hagamos lo demás.</p>
        </section>

        <section class="pedido-card">
            <h2>Tu selección</h2>
            <p class="pedido-sub">Estas son las pizzas que vas a disfrutar.</p>

            <?php
            if(isset($_SESSION['carrito']) && count($_SESSION['carrito']) > 0){

                foreach($_SESSION['carrito'] as $id => $pizza){

                    $subtotal = $pizza['precio'] * $pizza['cantidad'];
                    $total += $subtotal;
            ?>

                <div class="pizza-seleccionada">

                    <div class="pizza-detalle">
                        <strong>
                            <?php echo htmlspecialchars($pizza['nombre']); ?>
                        </strong>

                        <p>
                            Cantidad: <?php echo $pizza['cantidad']; ?>
                        </p>

                        <p>
                            Subtotal: $<?php echo number_format($subtotal, 2); ?>
                        </p>
                    </div>

                    <form method="POST" action="services/eliminar_pizza.php">
                        <input
                            type="hidden"
                            name="id"
                            value="<?php echo htmlspecialchars($id); ?>"
                        >

                        <button type="submit" class="btn-eliminar">
                            Eliminar
                        </button>
                    </form>

                </div>

            <?php
                }
            }
            else{
                echo '<p class="pedido-vacio">Todavía no agregas pizzas. ¡Regresa al menú y elige tus favoritas!</p>';
            }
            ?>

            <p class="pedido-total">
                <span>TOTAL</span>
                <span>$<?php echo number_format($total, 2); ?></span>
            </p>

            <a href="index.php#menu" class="btn btn-secundario">
                + Agregar pizzas
            </a>
        </section>

        <section class="pedido-card">
            <h2>¿A dónde lo llevamos?</h2>
            <p class="pedido-sub">No necesitas crear una cuenta para pedir.</p>

            <form method="POST" action="services/pedido.php">
                <fieldset>
                    <legend>Datos de entrega</legend>

                    <label for="nombre">Tu nombre</label>
                    <input type="text" id="nombre" name="nombre"
                        placeholder="¿Cómo te llamas?" required>

                    <label for="direccion">Dirección de entrega</label>
                    <input type="text" id="direccion" name="direccion"
                        placeholder="Calle, número y colonia" required>

                    <label for="telefono">Teléfono de contacto</label>
                    <input type="tel" id="telefono" name="telefono"
                        placeholder="Tu número de teléfono"
                        inputmode="tel" pattern="[0-9 +()-]{10,20}" required>

                    <label for="indicaciones">Referencias</label>
                    <textarea id="indicaciones" name="indicaciones"
                        placeholder="Color de la casa, entre calles, etc."
                        rows="3"></textarea>
                </fieldset>

                <input type="submit" value="CONFIRMAR PEDIDO"
                    name="req" class="btn btn-principal">
            </form>
        </section>

    </main>

    <footer class="footer">
<<<<<<< HEAD
        <span>LEVADURA CRIMINAL · MASA, QUESO Y REBELDÍA&copy;</span>
=======
        <span>LEVADURA CRIMINAL · MASA, QUESO Y REBELDÍA · Derechos Reservados Ing.Monserrat Ing.Melany Ing.Atziri Ing.Diego&copy;</span>
>>>>>>> ca7bf9583a709bc8b438b766f274f89a29493bf8
    </footer>

</body>
</html>