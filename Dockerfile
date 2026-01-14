# Gunakan PHP versi 8.2 dengan FPM
FROM php:8.2-fpm

# Set working directory di container
WORKDIR /var/www/html

# Install ekstensi yang diperlukan Laravel
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libzip-dev \
    libonig-dev \
    curl \
    && docker-php-ext-install pdo_mysql zip

# Copy file composer dan install dependencies
COPY composer.json composer.lock ./
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer \
    && composer install --no-dev --optimize-autoloader

# Copy seluruh project Laravel ke container
COPY . .

# Expose port untuk Laravel serve
EXPOSE 8000

# Start command
CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8000"]
