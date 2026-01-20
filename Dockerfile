# 1. Start with a pre-configured PHP 8.1 + Apache image
FROM php:8.1-apache

# 2. Install system tools needed for Composer (zip, git)
RUN apt-get update && apt-get install -y \
    git \
    zip \
    unzip

# 3. Install PHP extensions for MySQL (The image doesn't have them by default)
RUN docker-php-ext-install mysqli pdo pdo_mysql

# 4. Install Composer directly from the official image
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# 5. Set the working directory inside the container
WORKDIR /var/www/html

# 6. Copy all your files (index.php, db-config.php, etc.) into the container
COPY . .

# 7. Run Composer to install the AWS SDK
RUN composer install

# 8. Open Port 80
EXPOSE 80
