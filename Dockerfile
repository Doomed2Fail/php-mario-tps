FROM php:8.2-apache

# Activer GD (pour le CAPTCHA) et PDO MySQL / SQLite (pour le CRUD)
RUN apt-get update && apt-get install -y libpng-dev libjpeg-dev libfreetype6-dev libsqlite3-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install gd pdo pdo_mysql pdo_sqlite \
    && rm -rf /var/lib/apt/lists/*

WORKDIR /var/www/html
COPY . /var/www/html

# Permissions d'écriture pour les dossiers uploads/ et data/
RUN chown -R www-data:www-data /var/www/html/app-complete/uploads /var/www/html/app-complete/data /var/www/html/tp3-upload/uploads /var/www/html/tp5-chat

EXPOSE 80
