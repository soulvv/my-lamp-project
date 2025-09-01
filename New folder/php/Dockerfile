# PHP with Apache
FROM php:8.2-apache

# Install MySQL extensions
RUN docker-php-ext-install mysqli pdo pdo_mysql && docker-php-ext-enable mysqli

# Copy app files
COPY ./src /var/www/html/

# Expose Apache
EXPOSE 80
