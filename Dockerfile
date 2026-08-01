FROM php:8.2-apache

# Habilitar mod_rewrite de Apache para el enrutamiento
RUN a2enmod rewrite

# Instalar unzip (necesario para composer) y librerías para zip
RUN apt-get update && apt-get install -y unzip libzip-dev && rm -rf /var/lib/apt/lists/*

# Instalar extensiones necesarias para conectarse a MySQL/MariaDB y zip
RUN docker-php-ext-install pdo pdo_mysql mysqli zip

# Cambiar el DocumentRoot a /var/www/html/public
ENV APACHE_DOCUMENT_ROOT /var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf
RUN sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

# Instalar Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Configurar directorio de trabajo
WORKDIR /var/www/html

# Dar permisos al usuario de apache
RUN chown -R www-data:www-data /var/www/html
