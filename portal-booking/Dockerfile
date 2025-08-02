FROM composer:latest AS builder
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --no-plugins --no-scripts
COPY . .


# Laravel + Node.js + MySQL + PHP-FPM Dockerfile
FROM php:8.3-fpm

# Install system dependencies
RUN apt-get update && apt-get install -y \
    git \
    curl \
    zip \
    unzip \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    libzip-dev \
    default-mysql-client \
    gnupg \
    procps # ✅ tambahkan ini untuk `ps`, `pgrep`

# Install Node.js 18 (via NodeSource)
RUN curl -fsSL https://deb.nodesource.com/setup_18.x | bash - && \
    apt-get install -y nodejs

# Install PHP extensions
RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd zip

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Set working directory
WORKDIR /var/www/html

COPY --from=builder /app /var/www/html
RUN npm install && npm run build || true

# Set permissions
RUN chown -R www-data:www-data /var/www/html

# Expose port 9000 (php-fpm)
EXPOSE 9000

# Start php-fpm
CMD ["php-fpm"]
