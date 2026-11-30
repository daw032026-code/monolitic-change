# ---------- 1. Node: compila el CSS y el JS (carpeta public/build) ----------
FROM node:26 AS front
WORKDIR /app
COPY . .
RUN npm install
RUN npm run build

# ---------- 2. PHP + Apache: la aplicación Laravel ----------
FROM php:8.3-apache

# Extensión de PHP para conectar con MySQL y unzip para Composer
RUN apt-get update && apt-get install -y unzip
RUN docker-php-ext-install pdo_mysql

# Activa mod_rewrite (lo usan las rutas de Laravel)
RUN a2enmod rewrite

# Configuración de Apache (sirve la carpeta public) y de PHP (subir imágenes de hasta 10 MB)
COPY docker/000-default.conf /etc/apache2/sites-available/000-default.conf
COPY docker/uploads.ini /usr/local/etc/php/conf.d/uploads.ini

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Código de la aplicación + el CSS/JS compilado en el paso 1
WORKDIR /var/www/html
COPY . .
COPY --from=front /app/public/build public/build

# Dependencias de PHP
RUN composer install --no-dev

# Permisos para que Apache pueda escribir
RUN chown -R www-data:www-data storage bootstrap/cache public/imagenes
