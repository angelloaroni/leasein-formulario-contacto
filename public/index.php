<?php
declare(strict_types=1);
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Formulario de contacto</title>
    <link rel="stylesheet" href="css/contacto.css">
</head>
<body class="pagina-contacto">
    <main class="pagina-contacto__contenido">
        <section class="contacto" aria-labelledby="contacto-titulo">
            <header class="contacto__cabecera">
                <p class="contacto__categoria">Contacto</p>
                <h1 id="contacto-titulo" class="contacto__titulo">Conversemos.</h1>
                <p class="contacto__intro">Cuéntanos en qué podemos ayudarte.</p>
            </header>

            <form class="contacto__formulario" method="post">
                <div class="contacto__campo">
                    <label class="contacto__etiqueta" for="contacto-nombre">Nombre</label>
                    <input class="contacto__entrada" id="contacto-nombre" name="nombre" type="text" autocomplete="name" required aria-describedby="contacto-nombre-error">
                    <span class="contacto__error" id="contacto-nombre-error"></span>
                </div>

                <div class="contacto__campo">
                    <label class="contacto__etiqueta" for="contacto-email">Email</label>
                    <input class="contacto__entrada" id="contacto-email" name="email" type="email" autocomplete="email" required aria-describedby="contacto-email-error">
                    <span class="contacto__error" id="contacto-email-error"></span>
                </div>

                <div class="contacto__campo">
                    <label class="contacto__etiqueta" for="contacto-mensaje">Mensaje</label>
                    <textarea class="contacto__entrada" id="contacto-mensaje" name="mensaje" rows="5" required aria-describedby="contacto-mensaje-error"></textarea>
                    <span class="contacto__error" id="contacto-mensaje-error"></span>
                </div>

                <button class="contacto__boton" type="submit">Enviar mensaje <span aria-hidden="true">↗</span></button>
                <p class="contacto__estado" role="status" aria-live="polite"></p>
            </form>
        </section>
    </main>
</body>
</html>
