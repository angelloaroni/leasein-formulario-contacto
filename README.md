# Formulario de contacto

Proyecto de la parte 2 de la prueba técnica: un formulario de contacto adaptable, con validación en JavaScript puro y PHP, y almacenamiento en MySQL.

La aplicación presenta el bloque de contacto como una página independiente. El HTML y las clases del bloque están en `public/index.php` y `public/css/contacto.css`. La integración real en Elementor queda fuera de esta demostración.

## Tecnologías

- HTML, CSS y JavaScript puro, sin frameworks de JavaScript.
- PHP para procesar las solicitudes.
- MySQL para almacenar los contactos.

## Requisitos

- Git para clonar el repositorio.
- PHP 8.2 o superior con la interfaz de línea de comandos.
- Un navegador web.
- MySQL 8 y su cliente `mysql`, o el servicio MySQL de XAMPP (MariaDB).
- La extensión PHP `pdo_mysql` activa. Puedes comprobar que se cargó con `php -m`.

## Crear la base local

Clona el repositorio y entra en su carpeta antes de ejecutar los comandos:

```powershell
git clone https://github.com/angelloaroni/leasein-formulario-contacto.git
cd leasein-formulario-contacto
```

Si usas XAMPP en Windows, abre **XAMPP Control Panel** y pulsa **Start** junto a **MySQL**. Desde PowerShell, en la raíz del repositorio, abre el cliente con este comando. Ajusta la ruta si instalaste XAMPP en otra carpeta.

```powershell
& 'C:\xampp\mysql\bin\mysql.exe' -u root -p
```

Si usas MySQL por separado, inicia su servicio y abre el cliente con `mysql -u root -p`. Si el servidor usa un puerto distinto de `3306`, añade `-P` seguido del número de puerto al comando del cliente.

Introduce la contraseña de `root` o usa otra cuenta administradora. En el cliente de MySQL o MariaDB, ejecuta el siguiente bloque y reemplaza `TU_CONTRASENA_LOCAL` por la contraseña que quieres asignar a `usuario_local`.

```sql
CREATE DATABASE IF NOT EXISTS contactos CHARACTER SET utf8mb4;
USE contactos;
SOURCE database/contactos.sql;
CREATE USER IF NOT EXISTS 'usuario_local'@'127.0.0.1' IDENTIFIED BY 'TU_CONTRASENA_LOCAL';
GRANT INSERT ON contactos.contactos TO 'usuario_local'@'127.0.0.1';
```

El esquema puede aplicarse de nuevo a la misma base y conserva los registros existentes. MySQL asigna `fecha_envio` al insertar el contacto.

Escribe `exit` para volver a PowerShell.

## Configurar y ejecutar en PowerShell

Ejecuta este bloque en la misma terminal donde vas a arrancar PHP. Cuando se abra el cuadro de credenciales, ingresa la contraseña que asignaste a `usuario_local`. La cuenta `root` se usa para preparar la base y la aplicación se conecta con `usuario_local`. Si tu servidor MySQL usa un puerto distinto de `3306`, ajusta `DB_PORT`.

```powershell
$env:DB_HOST = '127.0.0.1'
$env:DB_PORT = '3306'
$env:DB_DATABASE = 'contactos'
$env:DB_USERNAME = 'usuario_local'
$credencial = Get-Credential -UserName $env:DB_USERNAME -Message 'Escribe la contraseña de usuario_local'
$env:DB_PASSWORD = $credencial.GetNetworkCredential().Password
php -d display_errors=Off -d log_errors=On -S 127.0.0.1:8000 -t public
```

Abre <http://127.0.0.1:8000/>. Pulsa `Ctrl+C` para detener el servidor local. `.env.example` sirve como referencia y PHP no carga archivos `.env` en este proyecto.

Si `php -m` no lista `pdo_mysql`, activa la extensión en `php.ini`. En Windows, si PHP está instalado en `C:\Program Files\php`, también puedes cargarla al arrancar la aplicación.

```powershell
php -d 'extension_dir=C:/Program Files/php/ext' -d extension=pdo_mysql -d display_errors=Off -d log_errors=On -S 127.0.0.1:8000 -t public
```

## Comprobar el primer envío

1. Deja PHP en ejecución, abre <http://127.0.0.1:8000/> y envía el formulario con datos ficticios, por ejemplo `Contacto Prueba`, `prueba@example.com` y `Mi primer mensaje`.
2. Comprueba que aparezca **«Gracias por contactarnos»**.
3. En otra terminal, vuelve a abrir el cliente de MySQL con la cuenta administradora o una cuenta con permiso de lectura. Ejecuta esta consulta y comprueba que aparezcan el mensaje y su fecha de envío.

```sql
SELECT id, nombre, email, mensaje, fecha_envio
FROM contactos.contactos
WHERE email = 'prueba@example.com'
ORDER BY id DESC
LIMIT 1;
```

Si usas XAMPP y prefieres una vista gráfica, inicia también **Apache**, abre <http://localhost/phpmyadmin/> y selecciona la base **contactos**, la tabla **contactos** y la pestaña **Examinar**.

## Probar el endpoint (opcional)

Desde otra terminal, envía un contacto de prueba al endpoint.

```powershell
curl.exe -i --data-urlencode "nombre=Contacto Prueba" --data-urlencode "email=prueba@example.com" --data-urlencode "mensaje=Prueba de persistencia" http://127.0.0.1:8000/contactos.php
```

La respuesta esperada es `201` con el JSON `{"guardado":true}`. Puedes comprobar la fila con la consulta de la sección anterior.

El endpoint acepta datos de formulario. Valida el nombre (hasta 120 caracteres), el correo (hasta 254) y el mensaje (hasta 5000). Responde con `422` y los errores por campo si los datos son inválidos, `405` para métodos distintos de POST, `415` si el formato no es de formulario y `503` si la base de datos no permite completar la operación.

## Otras comprobaciones del formulario

1. Abre la aplicación y deja los campos vacíos. Al enviar, deben aparecer los errores. Escribe un correo inválido y comprueba que se señala. Corrige los datos para continuar.
2. Al escribir en Mensaje debe aparecer «No compartas datos sensibles», sin tapar el campo. Comprueba la página tanto en escritorio como en una ventana estrecha y usa Tab para recorrer los controles.
3. Envía datos de prueba y comprueba que se muestre «Gracias por contactarnos» y que exista la fila correspondiente en la base. El botón permanece deshabilitado mientras se procesa el envío.
4. Para comprobar un fallo de conexión sin afectar una base en uso, inicia otra instancia de PHP con `DB_PORT` apuntando a un puerto local libre. En esa instancia, envía el formulario y comprueba que aparezca un error y se conserven los datos escritos. Restablece el puerto correcto antes de volver a usar el servidor.

## Prueba automatizada del backend (opcional)

La prueba requiere PHP con `pdo_mysql`, MySQL o MariaDB y una base separada llamada `contactos_test`. Usa un usuario de pruebas con permisos `SELECT`, `INSERT` y `DELETE` únicamente sobre esa base. El script inserta un registro con un identificador aleatorio y lo elimina al terminar. No uses datos personales.

Desde la raíz del proyecto, crea la base y aplica el esquema en el cliente MySQL con una cuenta administradora:

```sql
CREATE DATABASE IF NOT EXISTS contactos_test CHARACTER SET utf8mb4;
USE contactos_test;
SOURCE database/contactos.sql;
CREATE USER IF NOT EXISTS 'usuario_pruebas'@'127.0.0.1' IDENTIFIED BY 'TU_CONTRASENA_DE_PRUEBAS';
GRANT SELECT, INSERT, DELETE ON contactos_test.contactos TO 'usuario_pruebas'@'127.0.0.1';
```

Después, en PowerShell, configura la conexión de pruebas en esa terminal y ejecuta:

```powershell
$env:DB_HOST = '127.0.0.1'
$env:DB_PORT = '3306'
$env:DB_DATABASE = 'contactos_test'
$env:DB_USERNAME = 'usuario_pruebas'
$credencialPruebas = Get-Credential -UserName $env:DB_USERNAME -Message 'Contraseña del usuario de pruebas'
$env:DB_PASSWORD = $credencialPruebas.GetNetworkCredential().Password
php tests/backend.php
```

El script inicia un servidor PHP local temporal y verifica el método HTTP, el rechazo de datos inválidos, la inserción, la normalización y la fecha. Antes de volver a arrancar la aplicación, configura otra vez las variables de la base `contactos` en esa terminal.

Si aparece un error de conexión, revisa que el servicio de MySQL esté iniciado y que el puerto, usuario y contraseña coincidan. Si PHP informa que falta el controlador, verifica que `php -m` liste `pdo_mysql`. Si `SOURCE` no encuentra el archivo, inicia el cliente desde la raíz del repositorio.

## Desplegar en Railway

1. Crea un proyecto para el formulario y añade un servicio **MySQL**. Espera a que esté disponible.
2. Añade un servicio desde el repositorio [leasein-formulario-contacto](https://github.com/angelloaroni/leasein-formulario-contacto) y selecciona `main`. Si Railway no muestra el repositorio, dale acceso a ese repositorio desde su integración con GitHub.
3. En el servicio PHP, abre **Variables** y pega este bloque en **Raw Editor**. Si el servicio de base de datos tiene otro nombre, sustituye `MySQL` por su nombre en las referencias. Railway resuelve las credenciales desde el servicio de la base.

```dotenv
PORT=8080
DB_HOST=${{MySQL.MYSQLHOST}}
DB_PORT=${{MySQL.MYSQLPORT}}
DB_DATABASE=${{MySQL.MYSQLDATABASE}}
DB_USERNAME=${{MySQL.MYSQLUSER}}
DB_PASSWORD=${{MySQL.MYSQLPASSWORD}}
```

4. Configura el comando previo al despliegue desde **Settings → Deploy → Pre-deploy Command** del servicio PHP:

   ```text
   php scripts/aplicar-esquema.php
   ```

   El script usa las variables del servicio y puede ejecutarse más de una vez conservando los contactos existentes. Si usas una cuenta MySQL distinta de la que proporciona Railway, necesita permisos para crear la tabla y guardar registros. Railway está retirando el soporte de `railway.json` para servicios nuevos, así que configura el comando en el panel y comprueba en los logs que se ejecutó.

   En el despliegue de esta entrega, la tabla se creó manualmente con el contenido de `database/contactos.sql` desde **MySQL → Database**. Si el despliegue inicia pero la tabla no existe, puedes aplicar ese mismo esquema allí.
5. En el servicio PHP, abre **Settings → Networking → Public Networking → Generate Domain**. Si Railway pide un puerto de destino, usa `8080`. Conserva MySQL en la red privada del proyecto.

Para validar el despliegue, abre el dominio HTTPS generado. Intenta enviar campos vacíos o un correo inválido. Corrige los campos, verifica que al escribir aparezca «No compartas datos sensibles» y envía un contacto con datos ficticios como `entrega@example.com`. Confirma que la página muestre «Gracias por contactarnos» y que exista una fila nueva con ese correo y su fecha en **MySQL → Database → contactos**. Revisa también la página en móvil.

## Enlaces de entrega

- Parte 1 · [Repositorio de gestión de equipos](https://github.com/angelloaroni/leasien-gestion-equipos) y [aplicación de gestión de equipos](https://leasien-gestion-equipos-production.up.railway.app/).
- Parte 2 · [Repositorio del formulario](https://github.com/angelloaroni/leasein-formulario-contacto) y [formulario desplegado](https://leasein-formulario-contacto-production.up.railway.app/).

Se verificó el envío del formulario desplegado y la presencia de registros en la tabla MySQL de Railway. La aplicación de gestión de equipos también se comprobó en el navegador.

Antes de entregar, comprueba que ambos enlaces de aplicación abran y que el evaluador pueda acceder a los repositorios privados. Revisa que `main` en GitHub incluya los commits de integración y que las credenciales estén configuradas en Railway.

## Estructura

```text
public/             Archivos accesibles desde el navegador y página inicial
  css/              Estilos del formulario
  js/               Validación y estados del formulario
src/                Normalización de datos y persistencia con PDO
database/           Esquema de MySQL
scripts/            Aplicación del esquema antes del despliegue
tests/              Prueba de integración del backend
docs/               Documentación adicional (pendiente)
.env.example        Variables de conexión propuestas, sin secretos
```

Los archivos `.gitkeep` conservan en Git los directorios que aún están vacíos.
