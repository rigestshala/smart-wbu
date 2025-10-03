# Set the base image for subsequent instructions
FROM php:8.2-fpm
# Update packages
RUN apt-get update

# Install PHP and composer dependencies
RUN apt-get install -qq git curl libmcrypt-dev libjpeg-dev libpng-dev libfreetype6-dev libbz2-dev nodejs libpq-dev libzip-dev

# Clear out the local repository of retrieved package files
RUN apt-get clean

# Install npm
RUN curl -s -L npmjs.org/install.sh | sh

# Install needed extensions
# Here you can install any other extension that you need during the test and deployment process
RUN docker-php-ext-install bcmath pdo pdo_mysql pgsql pdo_pgsql gd zip ctype

# Install Composer
RUN curl --silent --show-error https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# Install Laravel Envoy
RUN composer global require "laravel/envoy=~2.0"

# # Expose port 9000
# EXPOSE 9000


CMD ["php-fpm"]

