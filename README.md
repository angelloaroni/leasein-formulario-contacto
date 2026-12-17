# Formulario de contacto

Proyecto de la parte 2 de la prueba técnica: un formulario de contacto que simulará un bloque personalizado de Elementor. El formulario HTML ya cuenta con sus campos y etiquetas; los estilos, la validación con JavaScript y el almacenamiento se implementarán en etapas posteriores.

## Tecnologías previstas

- HTML, CSS y JavaScript puro, sin frameworks de JavaScript.
- PHP para procesar las solicitudes.
- MySQL para almacenar los contactos.

## Requisitos

- PHP 8.2 o superior con la interfaz de línea de comandos.
- Un navegador web.
- Para la futura persistencia: MySQL y la extensión PHP `pdo_mysql`. Todavía no se necesita una base de datos para arrancar esta etapa.

## Ejecutar la base localmente

Desde la raíz del repositorio:

```bash
php -S 127.0.0.1:8000 -t public
```

Abrir <http://127.0.0.1:8000/>. Se mostrará el formulario. En esta etapa, enviarlo todavía no guarda los datos. Para detener el servidor, pulsar `Ctrl+C` en la terminal. El servidor integrado de PHP es para desarrollo local.

## Configuración de la base de datos

El archivo `.env.example` describe los nombres previstos para la conexión a MySQL y no contiene credenciales reales. En etapas posteriores se implementará la lectura de esa configuración y la creación de la tabla `contactos`; actualmente no existe conexión ni carga automática del archivo. No subir credenciales al repositorio: los archivos `.env` locales están excluidos por `.gitignore`.

## Estructura

```text
public/             Archivos accesibles desde el navegador y página inicial
  css/              Estilos del formulario (pendiente)
  js/               JavaScript del formulario (pendiente)
src/                Código PHP de la aplicación (pendiente)
database/           Esquema de MySQL (pendiente)
docs/               Documentación adicional (pendiente)
.env.example        Variables de conexión propuestas, sin secretos
```

Los archivos `.gitkeep` conservan en Git los directorios que aún están vacíos.
