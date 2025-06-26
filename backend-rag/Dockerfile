# Gunakan image resmi PHP 8.2 FPM
FROM php:8.2-fpm

# Set working directory
WORKDIR /var/www/html

# Install dependensi sistem yang umum dibutuhkan Laravel
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    libpq-dev \ 
    libzip-dev \
    zlib1g-dev

# Install ekstensi PHP yang dibutuhkan
RUN docker-php-ext-install pdo pdo_pgsql mbstring exif pcntl bcmath gd zip

# Install redis dari PECL (PHP Extension Community Library) dan aktifkan
RUN pecl install redis && docker-php-ext-enable redis

RUN docker-php-ext-install opcache

# Install Composer (dependency manager untuk PHP)
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# 1. Copy hanya file dependensi
COPY composer.json composer.lock ./

# Install dependensi PHP dengan Composer
# Mode untuk Production
# RUN composer install --no-interaction --no-autoloader --no-scripts --no-dev

# Mode untuk Development
RUN composer install --no-interaction --no-autoloader --no-scripts

# Copy semua file proyek
COPY . .

# Mode untuk Production
# RUN composer dump-autoload --optimize --no-dev

# Mode untuk Development
RUN composer dump-autoload --optimize

# Set permissions untuk folder storage dan bootstrap/cache
RUN chown -R www-data:www-data storage bootstrap/cache
RUN chmod -R 775 storage bootstrap/cache

# Expose port 9000 untuk PHP-FPM
EXPOSE 9000

# Perintah default untuk menjalankan PHP-FPM
CMD ["php-fpm"]