
FROM php:8.3-apache

RUN docker-php-ext-install pdo_pgsql

COPY config/ /var/www/config/
COPY public/ /var/www/html/

EXPOSE 80
