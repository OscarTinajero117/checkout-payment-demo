# Entendiendo el Proyecto (Arquitectura)

Este documento explica de forma sencilla cómo interactúan las distintas partes del proyecto para lograr un pago exitoso con Mercado Pago.

## Flujo del Checkout Pro

### 1. El Frontend (HTML + JavaScript)
- **`public/checkout.php`:** Es la vista principal. Aunque tiene extensión `.php`, en su mayoría es código HTML estilizado con Bootstrap 5. Usamos `.php` para poder inyectar la `MP_PUBLIC_KEY` directamente en el Javascript de forma segura desde el archivo `.env`.
- **`public/js/index.js`:** Controla la interactividad del usuario.
  1. Detecta cuando el usuario hace clic en "Pagar ahora".
  2. Envía la cantidad y el precio del libro mediante una llamada (`fetch`) a tu propio servidor backend.
  3. Recibe un ID (`preference.id`).
  4. Usa este ID junto con la librería de *Mercado Pago SDK V2* para renderizar el botón de pago inteligente (Wallet Brick).

### 2. El Backend (PHP)
- **`public/index.php`:** Actúa como el controlador principal ("Enrutador").
  - Si entras a la raíz `/`, carga `checkout.php`.
  - Si entras a `/create_preference` (vía POST), recibe los datos enviados por Javascript.
    1. Utiliza la librería `mercadopago/dx-php` (versión 3.x) para autenticarse usando tu `MP_ACCESS_TOKEN`.
    2. Construye una orden detallada (ítems, precios, urls de retorno).
    3. Se comunica directamente con los servidores de Mercado Pago para registrar esta orden.
    4. Responde a tu Javascript entregándole el ID de la Preferencia recién creada.

### 3. Seguridad y Configuración
- **`.env` y `Dotenv`:** En un entorno profesional, jamás debes subir tus llaves al código. Utilizamos la librería `vlucas/phpdotenv` para cargar dinámicamente las credenciales cada vez que un usuario interactúa con tu app.
- **Docker (`Dockerfile` y `docker-compose.yml`):** Define el ecosistema.
  - El servidor web expuesto en el puerto 8080 ejecuta Apache con PHP 8.2 y las librerías necesarias.
  - La base de datos opera en MariaDB lista para guardar las futuras órdenes.

## ¿Qué sigue para tu certificación?

Para completar una integración 100% robusta, todavía falta implementar las **Notificaciones Webhooks**:
- Cuando alguien paga, tu tienda no debe confiar solo en la redirección a `/feedback` (ya que el usuario podría cerrar la pestaña antes de volver). 
- Mercado Pago envía una notificación en segundo plano a una URL pública de tu servidor para avisarte que el pago fue exitoso, y es ahí donde debes guardar la compra en tu base de datos (`src/Database.php`).
