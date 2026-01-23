FROM php:8.1-apache
RUN apt-get update && apt-get install -y \
    git \
    zip \
    unzip
RUN docker-php-ext-install mysqli pdo pdo_mysql
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer
WORKDIR /var/www/html
COPY . .
RUN composer install
EXPOSE 80
