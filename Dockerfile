FROM php:8.2-apache

RUN apt-get update && apt-get install -y curl && docker-php-ext-install curl
RUN a2enmod rewrite headers
COPY ./public/ /var/www/html/
RUN chown -R www-data:www-data /var/www/html