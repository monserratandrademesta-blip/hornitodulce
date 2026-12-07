<?php
    session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso | Levadura Criminal</title>
    <link rel="stylesheet" href="css/login.css">
</head>
<body>

<div class="topline"></div>

<div class="announcement">
    Levadura Criminal · Pizza con actitud
</div>

<header class="nav">
    <div class="brand">
        <div class="brandmark">LC</div>
        <div>
            <div class="brandname">LEVADURA CRIMINAL</div>
            <div class="brandtag">PIZZA CON ACTITUD</div>
        </div>
    </div>
</header>

<main class="login-container">
    <section class="login-card">

        <p class="kicker">BIENVENIDO A LA BANDA</p>

        <h1>¡Qué bueno que volviste!</h1>

        <p class="login-description">
            Ingresa tus datos de usuario para iniciar sesión.
        </p>

        <form id="loginForm" method="POST" action="services/usuario.php">

            <input type="hidden" name="req" value="Login">

            <label class="form-label" for="usu">
                Usuario
            </label>

            <input
                class="field"
                id="usu"
                name="usu"
                type="text"
                placeholder="Ingresa tu usuario"
                autocomplete="username"
                required
            >

            <label class="form-label" for="pass">
                Contraseña
            </label>

            <input
                class="field"
                id="pass"
                name="pass"
                type="password"
                placeholder="Ingresa tu contraseña"
                autocomplete="current-password"
                required
            >

            <input class="btn login-submit" type="submit" value="Login">

        </form>

        <br>

        <form method="POST" action="registrar.php">
            <input class="btn registro-submit" type="submit" value="Crear nuevo usuario">
        </form>

    </section>
</main>

<footer class="footer">
    <strong>LEVADURA CRIMINAL</strong>
    <p>PIZZA CON ACTITUD · HECHA EN MÉXICO · &copy;2026 | Ing.Monserrat Ing.Melany Ing.Atziri Ing.Diego&copy;</p>
</footer>

</body>
</html>