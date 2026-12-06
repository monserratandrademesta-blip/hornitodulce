<?php
    session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro | Levadura Criminal</title>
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

        <p class="kicker">ÚNETE A LA BANDA</p>

        <h1>Crear una cuenta</h1>

        <p class="login-description">
            Ingresa tus datos para registrarte.
        </p>

        <form method="POST" action="services/usuario.php">

            <input type="hidden" name="req" value="Registro">

            <label class="form-label" for="nombre">
                Nombre completo
            </label>

            <input
                class="field"
                id="nombre"
                name="nombre"
                type="text"
                placeholder="Ingresa tu nombre"
                required
            >

            <label class="form-label" for="usu">
                Usuario
            </label>

            <input
                class="field"
                id="usu"
                name="usu"
                type="text"
                placeholder="Crea tu usuario"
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
                placeholder="Crea tu contraseña"
                required
            >

            <input class="btn login-submit" type="submit" value="Crear cuenta">

        </form>

        
    </section>
</main>

<footer class="footer">
    <strong>LEVADURA CRIMINAL</strong>
    <p>PIZZA CON ACTITUD · HECHA EN MÉXICO · &copy;2026 | IngMelany&copy;</p>
</footer>

</body>
</html>