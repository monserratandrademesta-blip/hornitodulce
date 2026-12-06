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
    <title>Levadura Criminal | Pizza con actitud</title>

    <link rel="stylesheet" href="../css/index.css">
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
       <a href="index.php#inicio">Inicio</a>
    <a href="index.php#menu">Menú</a>
    <a href="services/pedido.php">Mi pedido <span id="contadorCarrito"></span></a>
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

                    <button class="add" type="button"
                        data-nombre="La Pepperoni"
                        data-precio="149">
                        Agregar al pedido
                    </button>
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

                    <button class="add" type="button"
                        data-nombre="La Hawaiana"
                        data-precio="159">
                        Agregar al pedido
                    </button>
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

                    <button class="add" type="button"
                        data-nombre="Quattro Formaggi"
                        data-precio="169">
                        Agregar al pedido
                    </button>
                </div>
            </article>

        </div>

        <p id="mensajeCarrito" class="mensaje-carrito" role="status"></p>

        <div class="menu-action">
            <a class="btn" href="services/pedido.phpl">Ver mi pedido</a>
        </div>

    </section>

</main>

<footer class="footer">
    <strong>LEVADURA CRIMINAL</strong>
    <p>PIZZA CON ACTITUD · HECHA EN MÉXICO · ©2026</p>
</footer>

<script>

    const CLAVE_CARRITO = "levaduraCriminalCarrito";

    function obtenerCarrito() {

        try {
            const carrito = JSON.parse(
                localStorage.getItem(CLAVE_CARRITO) || "[]"
            );

            return Array.isArray(carrito) ? carrito : [];

        } catch (error) {
            return [];
        }
    }

    function actualizarContador() {

        const carrito = obtenerCarrito();

        let cantidad = 0;

        carrito.forEach(function(producto) {
            cantidad = cantidad + Number(producto.cantidad);
        });

        document.getElementById("contadorCarrito").textContent =
            cantidad ? "(" + cantidad + ")" : "";
    }

    document.querySelectorAll(".add").forEach(function(boton) {

        boton.addEventListener("click", function() {

            const nombre = boton.dataset.nombre;
            const precio = Number(boton.dataset.precio);

            const carrito = obtenerCarrito();

            let encontrado = false;

            carrito.forEach(function(producto) {

                if(producto.nombre == nombre) {
                    producto.cantidad++;
                    encontrado = true;
                }

            });

            if(encontrado == false) {

                carrito.push({
                    nombre: nombre,
                    precio: precio,
                    cantidad: 1
                });

            }

            localStorage.setItem(
                CLAVE_CARRITO,
                JSON.stringify(carrito)
            );

            actualizarContador();

            document.getElementById("mensajeCarrito").textContent =
                nombre + " se agregó a tu pedido.";

        });

    });

    actualizarContador();

</script>

</body>
</html>