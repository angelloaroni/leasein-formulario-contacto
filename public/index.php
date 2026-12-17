<?php
declare(strict_types=1);
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Contacto | Leasein</title>
    <link rel="stylesheet" href="css/contacto.css">
    <script src="js/contacto.js" defer></script>
</head>
<body class="pagina-contacto">
    <main class="pagina-contacto__contenido">
        <section class="contacto" aria-labelledby="contacto-titulo">
            <div class="contacto__panel">
                <header class="contacto__cabecera">
                    <p class="contacto__marca">Leasein</p>
                    <h1 id="contacto-titulo" class="contacto__titulo">Conversemos</h1>
                    <p class="contacto__intro">Cuéntanos en qué podemos ayudarte.</p>
                </header>

                <div class="contacto__directo">
                    <address>
                        <a href="mailto:conversemos@leasein.pe">
                            <svg aria-hidden="true" viewBox="0 0 24 24"><rect x="2.5" y="5" width="19" height="14" rx="3"/><path d="m3 7 9 6 9-6"/></svg>
                            conversemos@leasein.pe
                        </a>
                        <a href="tel:+51987146591">
                            <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M7.5 3H5a2 2 0 0 0-2 2c0 8.8 7.2 16 16 16a2 2 0 0 0 2-2v-2.5l-5-2-2 2a14 14 0 0 1-6.5-6.5l2-2z"/></svg>
                            +51 987 146 591
                        </a>
                        <span>
                            <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.8"/></svg>
                            Miraflores, Lima, Perú
                        </span>
                    </address>
                    <p class="contacto__insignia">Atención personalizada</p>
                </div>
            </div>

            <form class="contacto__formulario" action="contactos.php" method="post">
                <div class="contacto__encabezado-formulario">
                    <h2>Tu consulta</h2>
                    <p>Todos los campos son obligatorios.</p>
                </div>

                <div class="contacto__campo">
                    <label for="contacto-nombre">Nombre</label>
                    <div class="contacto__control">
                        <svg aria-hidden="true" viewBox="0 0 24 24"><circle cx="12" cy="7.5" r="4"/><path d="M4.5 21v-1a7.5 6 0 0 1 15 0v1"/></svg>
                        <input class="contacto__entrada" id="contacto-nombre" name="nombre" type="text"
                               placeholder="Valeria Torres" autocomplete="name" required aria-describedby="contacto-nombre-error">
                    </div>
                    <span class="contacto__error" id="contacto-nombre-error"></span>
                </div>

                <div class="contacto__campo">
                    <label for="contacto-email">Email</label>
                    <div class="contacto__control">
                        <svg aria-hidden="true" viewBox="0 0 24 24"><rect x="2.5" y="5" width="19" height="14" rx="3"/><path d="m3 7 9 6 9-6"/></svg>
                        <input class="contacto__entrada" id="contacto-email" name="email" type="email"
                               placeholder="valeria@empresa.pe" autocomplete="email" required aria-describedby="contacto-email-error">
                    </div>
                    <span class="contacto__error" id="contacto-email-error"></span>
                </div>

                <div class="contacto__campo contacto__mensaje">
                    <label for="contacto-mensaje">Mensaje</label>
                    <div class="contacto__control">
                        <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M21 11.5a9 8.5 0 0 1-12.8 7.7L3 21l1.5-5.2A9 8.5 0 1 1 21 11.5Z"/><path d="M8 10h8m-8 4h5"/></svg>
                        <textarea class="contacto__entrada" id="contacto-mensaje" name="mensaje" rows="5"
                                  placeholder="Cuéntanos un poco más sobre tu consulta…" required aria-describedby="contacto-mensaje-error"></textarea>
                    </div>
                    <span class="contacto__error" id="contacto-mensaje-error"></span>
                    <div role="status">
                        <p class="contacto__ayuda" id="contacto-mensaje-ayuda" hidden>No compartas datos sensibles</p>
                    </div>
                </div>

                <button class="contacto__boton" type="submit">
                    Enviar mensaje
                    <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M5 19 19 5M6 5h13v13"/></svg>
                </button>
                <p class="contacto__estado" role="status" aria-live="polite"></p>
            </form>
        </section>
    </main>
</body>
</html>
