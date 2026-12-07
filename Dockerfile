# ChizCuit Order — Laravel 12 di Railway (Free Plan, Rp0)
# Jalur deploy: Dockerfile (bukan Nixpacks), karena build-nya eksplisit,
# teruji untuk Laravel + Apache, dan DocumentRoot / ekstensi PHP-nya
# bisa dikunci persis seperti di laptop (PHP 8.3, pdo_mysql, dll).
# Railway menjalankan image ini; start command default-nya dari CMD di bawah
# (apache2-foreground) dan ENTRYPOINT menjalankan docker/entrypoint.sh dulu.
FROM php:8.3-apache

# --- Dependensi sistem + ekstensi PHP yang dibutuhkan Laravel 12 ---
RUN apt-get update && apt-get install -y --no-install-recommends \
        git unzip curl \
        libpng-dev libjpeg-dev libfreetype6-dev \
        libzip-dev libonig-dev libxml2-dev libicu-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" \
        pdo_mysql mbstring exif pcntl bcmath gd zip intl \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# mod_rewrite wajib untuk routing Laravel (public/.htaccess)
RUN a2enmod rewrite

# Composer (hanya untuk build, bukan runtime)
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Install dependency dulu (layer ini ter-cache bila composer.* tidak berubah)
COPY composer.json composer.lock ./
RUN composer install --no-dev --optimize-autoloader --no-interaction --no-scripts

# Salin sisa kode aplikasi
COPY . .

# VirtualHost Apache: DocumentRoot ke public/, AllowOverride All
# supaya public/.htaccess Laravel dibaca.
COPY docker/000-default.conf /etc/apache2/sites-available/000-default.conf

# Folder yang wajib ada + bisa ditulis web server
RUN mkdir -p storage/app/public/menu \
        storage/framework/cache/data \
        storage/framework/sessions \
        storage/framework/views \
        storage/logs \
        bootstrap/cache \
    && composer dump-autoload --optimize --no-scripts \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

# Railway menyuntikkan $PORT saat runtime; entrypoint yang mengatur
# Apache agar listen di $PORT itu (lihat docker/entrypoint.sh).
EXPOSE 80

ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
CMD ["apache2-foreground"]
