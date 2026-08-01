# Tinajero Tech Store - Demo de Pago (Mercado Pago)

Este es un proyecto de demostración "dockerizado" para practicar y realizar la integración de **Checkout Pro** de Mercado Pago. Todo el ecosistema ha sido configurado para que sea seguro, moderno y responsivo.

El proyecto cuenta con un frontend en **Bootstrap 5.3** y **Vanilla JS**, y un backend en **PHP 8.2** con soporte para variables de entorno (`.env`) y base de datos MariaDB.

## Estructura del Proyecto

- `public/`: Archivos y scripts de acceso público.
  - `checkout.php`: La vista principal de la tienda (HTML + inyección de variables PHP).
  - `css/`, `js/`, `img/`: Recursos estáticos.
  - `index.php`: Controlador y enrutador principal de la aplicación.
  - `test_api.php`: Script de prueba independiente para depurar la API de Mercado Pago.
- `docs/`: Documentación detallada del proyecto (arquitectura, flujos, etc.).
- `src/`: Lógica de backend adicional (Ej. `Database.php`).
- `database/`: Scripts de inicialización SQL (`init.sql`).
- `.env`: (Deberás crearlo a partir de `.env.example`) Contiene tus credenciales seguras.

## Requisitos Previos

- Tener [Docker](https://www.docker.com/products/docker-desktop) instalado.
- Credenciales de prueba de [Mercado Pago Developers](https://developers.mercadopago.com/panel/credentials).

## Instalación y Ejecución

Consulta la documentación completa en la carpeta `docs/` para ver instrucciones detalladas:
1. [Guía Paso a Paso](docs/01-guia-paso-a-paso.md)
2. [Entendiendo el Proyecto](docs/02-arquitectura.md)

### Inicio rápido:
1. Copia el archivo `.env.example` y renómbralo a `.env`.
2. Coloca tu `MP_ACCESS_TOKEN` y `MP_PUBLIC_KEY` en el archivo `.env`.
3. Levanta el proyecto con Docker:
   ```bash
   docker-compose up -d --build
   ```
4. Accede a `http://localhost:8080`.

## Base de Datos

El contenedor de MariaDB iniciará usando las credenciales definidas en tu archivo `.env`. Por defecto (usando `.env.example`), la configuración es:
- **Host:** `db` / `localhost:3306`
- **Usuario:** `$DB_USER`
- **Contraseña:** `$DB_PASS`
- **Base de Datos:** `$DB_NAME`
