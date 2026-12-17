# Formulario de contacto

Proyecto de la parte 2 de la prueba técnica: un formulario de contacto adaptable, con validación en JavaScript puro y PHP, y almacenamiento en MySQL.

La aplicación presenta el bloque de contacto como una página independiente. El HTML y las clases del bloque están en `public/index.php` y `public/css/contacto.css`. La integración real en Elementor queda fuera de esta demostración.

## Tecnologías

- HTML, CSS y JavaScript puro, sin frameworks de JavaScript.
- PHP para procesar las solicitudes.
- MySQL para almacenar los contactos.

## Requisitos

- PHP 8.2 o superior con la interfaz de línea de comandos.
- Un navegador web.
- MySQL 8 y su cliente `mysql`.
- La extensión PHP `pdo_mysql` activa. Puedes comprobar que se cargó con `php -m`.

## Crear la base local

Clona el repositorio y entra en su carpeta antes de ejecutar los comandos:

```powershell
git clone https://github.com/angelloaroni/leasein-formulario-contacto.git
cd leasein-formulario-contacto
```

Desde la raíz del repositorio, abre el cliente con `mysql -u root -p` o con tu cuenta administradora. Ejecuta estas instrucciones en el cliente y reemplaza el texto de ejemplo por una contraseña local.

```sql
CREATE DATABASE IF NOT EXISTS contactos CHARACTER SET utf8mb4;
USE contactos;
SOURCE database/contactos.sql;
CREATE USER IF NOT EXISTS 'usuario_local'@'127.0.0.1' IDENTIFIED BY 'TU_CONTRASENA_LOCAL';
GRANT INSERT ON contactos.contactos TO 'usuario_local'@'127.0.0.1';
```

El esquema puede aplicarse de nuevo a la misma base y conserva los registros existentes. MySQL asigna `fecha_envio` al insertar el contacto.

## Configurar y ejecutar en PowerShell

Usa los nombres de variables de `.env.example`. PHP lee las variables del proceso. Configúralas en la terminal donde vas a arrancar el servidor o en tu entorno de despliegue. Evita guardar credenciales en Git.

```powershell
$env:DB_HOST = '127.0.0.1'
$env:DB_PORT = '3306'
$env:DB_DATABASE = 'contactos'
$env:DB_USERNAME = 'usuario_local'
$credencial = Get-Credential -UserName $env:DB_USERNAME -Message 'Escribe tu contraseña de MySQL'
$env:DB_PASSWORD = $credencial.GetNetworkCredential().Password
php -d display_errors=Off -d log_errors=On -S 127.0.0.1:8000 -t public
```

Abre <http://127.0.0.1:8000/>. Pulsa `Ctrl+C` para detener el servidor local. `.env.example` sirve como referencia y PHP no carga archivos `.env` en este proyecto.

Si `php -m` no lista `pdo_mysql`, activa la extensión en `php.ini`. En Windows, si PHP está instalado en `C:\Program Files\php`, también puedes cargarla al arrancar la aplicación.

```powershell
php -d 'extension_dir=C:/Program Files/php/ext' -d extension=pdo_mysql -d display_errors=Off -d log_errors=On -S 127.0.0.1:8000 -t public
```

## Probar el endpoint

Desde otra terminal, envía un contacto de prueba al endpoint.

```powershell
curl.exe -i --data-urlencode "nombre=Contacto Prueba" --data-urlencode "email=prueba@example.com" --data-urlencode "mensaje=Prueba de persistencia" http://127.0.0.1:8000/contactos.php
```

La respuesta esperada es `201` con el JSON `{"guardado":true}`. En el cliente MySQL, con una cuenta de lectura, puedes comprobar la fila con `SELECT id, nombre, email, mensaje, fecha_envio FROM contactos.contactos ORDER BY id DESC LIMIT 1;`.

El endpoint acepta datos de formulario. Valida el nombre (hasta 120 caracteres), el correo (hasta 254) y el mensaje (hasta 5000). Responde con `422` y los errores por campo si los datos son inválidos, `405` para métodos distintos de POST, `415` si el formato no es de formulario y `503` si la base de datos no permite completar la operación.

## Comprobar el formulario

1. Abre la aplicación y deja los campos vacíos. Al enviar, deben aparecer los errores. Escribe un correo inválido y comprueba que se señala. Corrige los datos para continuar.
2. Al escribir en Mensaje debe aparecer «No compartas datos sensibles», sin tapar el campo. Comprueba la página tanto en escritorio como en una ventana estrecha y usa Tab para recorrer los controles.
3. Envía datos de prueba y comprueba que se muestre «Gracias por contactarnos» y que exista la fila correspondiente en la base. El botón permanece deshabilitado mientras se procesa el envío.
4. Para comprobar un fallo de conexión sin afectar una base en uso, inicia otra instancia de PHP con `DB_PORT` apuntando a un puerto local libre. En esa instancia, envía el formulario y comprueba que aparezca un error y se conserven los datos escritos. Restablece el puerto correcto antes de volver a usar el servidor.

## Prueba automatizada del backend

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

## Estructura

```text
public/             Archivos accesibles desde el navegador y página inicial
  css/              Estilos del formulario
  js/               Validación y estados del formulario
src/                Normalización de datos y persistencia con PDO
database/           Esquema de MySQL
tests/              Prueba de integración del backend
docs/               Documentación adicional (pendiente)
.env.example        Variables de conexión propuestas, sin secretos
```

Los archivos `.gitkeep` conservan en Git los directorios que aún están vacíos.
