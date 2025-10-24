FROM php:8.4-apache

RUN docker-php-ext-install pdo pdo_mysql && \
    a2enmod rewrite

COPY .docker/php/000-default.conf /etc/apache2/sites-available/000-default.conf

WORKDIR /var/www/html

COPY . .
COPY .docker/php/.htaccess public/.htaccess

EXPOSE 80
