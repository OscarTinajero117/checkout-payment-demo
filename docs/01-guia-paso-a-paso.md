# Guía Paso a Paso

Sigue esta guía para poner en marcha el proyecto de demostración de **Checkout Pro** de Mercado Pago en tu entorno local.

## Paso 1: Configurar Variables de Entorno (.env)

El proyecto utiliza un archivo oculto `.env` para almacenar tus llaves de seguridad de manera protegida.
1. En la carpeta raíz del proyecto, busca el archivo `.env.example`.
2. Haz una copia de este archivo y renómbralo como `.env`.
3. Consigue tus credenciales de prueba en el [Panel de Desarrolladores de Mercado Pago](https://developers.mercadopago.com/panel/credentials).
4. Edita el archivo `.env` y pega tus llaves correspondientes:

```env
MP_ACCESS_TOKEN="APP_USR-00000000-00000-..."
MP_PUBLIC_KEY="APP_USR-00000000-0000-..."
```

*(Recuerda que el archivo `.env` nunca debe subirse a GitHub, por eso ya está incluido en `.gitignore`).*

## Paso 2: Levantar el Entorno con Docker

Este proyecto está pre-configurado para ejecutarse usando Docker, evitando problemas de versiones en tu computadora.

1. Abre tu terminal de comandos y navega hasta la carpeta del proyecto.
2. Ejecuta el siguiente comando:
   ```bash
   docker-compose up -d --build
   ```
3. Docker comenzará a descargar la imagen de PHP 8.2 (con Apache), instalará `vlucas/phpdotenv` mediante Composer, y encenderá la base de datos MariaDB. Esto puede tomar un par de minutos la primera vez.

## Paso 3: Probar la Tienda Localmente

Una vez que los contenedores estén corriendo (`mp_demo_app` y `mp_demo_db`):
1. Abre tu navegador de internet favorito.
2. Visita la dirección: [http://localhost:8080](http://localhost:8080)
3. Deberías ver la tienda **Tinajero Tech Store** cargada correctamente.

## Paso 4: Proceso de Compra (Testing)

1. En la tienda local, haz clic en el botón **Pagar ahora**.
2. La página realizará una petición a tu backend de PHP para generar un "ID de Preferencia".
3. A continuación, gracias a *Mercado Pago Bricks*, el botón de pago inteligente aparecerá en pantalla.
4. Para simular el pago, debes iniciar sesión en Mercado Pago con una cuenta de prueba de un "Comprador de Test" (creado desde el panel de desarrolladores). ¡Nunca uses tu cuenta real para pagar en modo test!
5. Al finalizar el pago exitosamente, Mercado Pago intentará redirigir (`auto_return`). *Nota: Si estás probando en `localhost`, el redireccionamiento automático está desactivado por seguridad, así que tendrás que pulsar "Volver al sitio". Cuando subas tu sitio a producción, el auto-retorno se activará solo.*
