FROM php:8.2-fpm

# Install system dependencies
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip

# Clear cache
RUN apt-get clean && rm -rf /var/lib/apt/lists/*

# Install PHP extensions
RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd

# Install Redis extension
RUN pecl install redis && docker-php-ext-enable redis

# Get latest Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Set working directory
WORKDIR /var/www/laravel

# Copy application files
COPY src/ .

# Install Laravel dependencies
RUN composer install

# Create necessary directories
RUN mkdir -p bootstrap/cache storage/logs \
    && chmod -R 777 bootstrap/cache storage

# Generate application key
RUN php artisan key:generate --ansi

# Set permissions
RUN chown -R www-data:www-data /var/www/laravel/storage \
    && chmod -R 755 /var/www/laravel/storage \
    && chown -R www-data:www-data /var/www/laravel/bootstrap/cache \
    && chmod -R 755 /var/www/laravel/bootstrap/cache

# Expose port
EXPOSE 9000

CMD ["php-fpm"]
