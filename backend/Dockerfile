
FROM php:8.3-apache

RUN apt-get update \
    && apt-get install -y libpq-dev \
    && docker-php-ext-install pdo_pgsql \
    && echo "output_buffering=4096" > /usr/local/etc/php/conf.d/output-buffering.ini \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

COPY config/ /var/www/config/
COPY public/ /var/www/html/

EXPOSE 80
