FROM php:8.3-apache

RUN docker-php-ext-install mysqli

# display_errors=Off, log_errors=On, dll. (supaya error mentah tidak tampil)
COPY docker/php.ini /usr/local/etc/php/conf.d/app.ini

WORKDIR /var/www/html
COPY . . 

RUN mkdir -p image && chown -R www-data:www-data image