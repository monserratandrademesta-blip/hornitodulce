<?php
session_start();
if(!isset($_SESSION['usu'])){
    header("Location: login.php");
    die();
}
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
    <title>Levadura Criminal | Pizza con actitud</title>
<<<<<<< HEAD

    <link rel="stylesheet" href="../css/index.css">
=======
    <link rel="stylesheet" href="css/estilo.css">
>>>>>>> 27bf48f2deb56336e7debc198f31ff6206713b51
</head>
<body>
<header class="nav">
    <a class="brand" href="#inicio">
        <div class="brandmark">LC</div>
        <div>
            <div class="brandname">LEVADURA CRIMINAL</div>
            <div class="brandtag">PIZZA CON ACTITUD</div>
        </div>
    </a>
    <nav class="navlinks">
<<<<<<< HEAD
       <a href="index.php#inicio">Inicio</a>
    <a href="index.php#menu">Menú</a>
    <a href="services/pedido.php">Mi pedido <span id="contadorCarrito"></span></a>
=======
        <a href="#inicio">Inicio</a>
        <a href="#menu">Menú</a>
        <a href="pedido.php">Mi pedido</a>
>>>>>>> 27bf48f2deb56336e7debc198f31ff6206713b51
        <a href="services/salir.php">Cerrar sesión</a>
    </nav>
</header>
<main>
    <section class="hero" id="inicio">
        <div class="hero-copy">
            <p class="eyebrow">HECHA EN MÉXICO · DESDE 1985</p>
            <h1>
                La masa del delito,
                <em>el sabor de la calle.</em>
            </h1>
            <p>
                Buen queso, buena masa y cero aburrimiento.
                Descubre nuestras pizzas y encuentra tu favorita.
            </p>
            <a class="btn" href="#menu">Conocer el menú</a>
        </div>
        <div class="hero-photo">
            <img src="imgs/portada.jpeg" alt="Pizza de Levadura Criminal">
        </div>
    </section>
    <section class="section" id="menu">
        <div class="section-head">
            <div>
                <p class="kicker">NUESTRO MENÚ</p>
                <h2>Estas pizzas sí son un delito.</h2>
            </div>
            <p class="section-sub">
                Elige tu favorita y agrégala a tu pedido.
            </p>
        </div>
        <?php
        if($mensaje != ""){
            echo "<p class='mensaje-carrito'>" . htmlspecialchars($mensaje) . "</p>";
        }
        ?>
        <div class="menu-grid">
            <article class="product">
                <img src="imgs/pepperoni.jpg" alt="Pizza de pepperoni">
                <div class="product-info">
                    <span class="tag">LA SOSPECHOSA</span>
                    <div class="product-top">
                        <h3>La Pepperoni</h3>
                        <span class="price">$149</span>
                    </div>
                    <p>Pepperoni, queso mozzarella y salsa de tomate.</p>
                    <form method="POST" action="services/agregar_pizza.php">
                        <input type="hidden" name="id" value="pepperoni">
                        <button class="add" type="submit">Agregar al pedido</button>
                    </form>
                </div>
            </article>
            <article class="product">
                <img src="imgs/hawaiana.jpg" alt="Pizza hawaiana">
                <div class="product-info">
                    <span class="tag">LA POLÉMICA</span>
                    <div class="product-top">
                        <h3>La Hawaiana</h3>
                        <span class="price">$159</span>
                    </div>
                    <p>Jamón, piña y queso fundido.</p>
                    <form method="POST" action="services/agregar_pizza.php">
                        <input type="hidden" name="id" value="hawaiana">
                        <button class="add" type="submit">Agregar al pedido</button>
                    </form>
                </div>
            </article>
            <article class="product">
                <img src="imgs/queso.jpeg" alt="Pizza cuatro quesos">
                <div class="product-info">
                    <span class="tag">LA CULPABLE</span>
                    <div class="product-top">
                        <h3>Quattro Formaggi</h3>
                        <span class="price">$169</span>
                    </div>
                    <p>Cuatro quesos y una costra irresistible.</p>
                    <form method="POST" action="services/agregar_pizza.php">
                        <input type="hidden" name="id" value="queso">
                        <button class="add" type="submit">Agregar al pedido</button>
                    </form>
                </div>
            </article>
        </div>
        <div class="menu-action">
<<<<<<< HEAD
            <a class="btn" href="services/pedido.phpl">Ver mi pedido</a>
=======
            <a class="btn" href="pedido.php">Ver mi pedido</a>
>>>>>>> 27bf48f2deb56336e7debc198f31ff6206713b51
        </div>
    </section>
</main>
<footer class="footer">
    <strong>LEVADURA CRIMINAL</strong>
    <p>PIZZA CON ACTITUD · HECHA EN MÉXICO · ©️2026</p>
</footer>
</body>
</html>