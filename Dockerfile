# Image produksi (Back4app Containers / Render / hosting Docker lain).
# Hugging Face menjalankan container sebagai user non-root (UID 1000) di port 7860,
# jadi Apache dikonfigurasi agar bisa berjalan tanpa root.
FROM php:8.4-apache

RUN apt-get update && apt-get install -y --no-install-recommends \
        libpng-dev libjpeg62-turbo-dev libfreetype6-dev libzip-dev libicu-dev unzip git ca-certificates \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" pdo_mysql gd zip intl bcmath opcache \
    && a2enmod rewrite headers \
    && rm -rf /var/lib/apt/lists/*

# Document root Laravel = folder public
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && sed -ri 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf \
    && printf '<Directory /var/www/html/public>\n    AllowOverride All\n</Directory>\nServerName localhost\n' > /etc/apache2/conf-available/laravel.conf \
    && a2enconf laravel \
    && printf '<IfModule mpm_prefork_module>\n    StartServers 2\n    MinSpareServers 1\n    MaxSpareServers 3\n    MaxRequestWorkers 6\n    MaxConnectionsPerChild 500\n</IfModule>\n' > /etc/apache2/mods-available/mpm_prefork.conf

# Batasi memori PHP agar muat di container kecil (256 MB)
RUN printf 'memory_limit=96M\nopcache.enable=1\nopcache.memory_consumption=32\nopcache.validate_timestamps=0\n' > /usr/local/etc/php/conf.d/lumyna.ini

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# User non-root (UID 1000) sesuai ketentuan Hugging Face Spaces
RUN useradd -m -u 1000 user
ENV APACHE_RUN_USER=user \
    APACHE_RUN_GROUP=user

WORKDIR /var/www/html

# Install dependency dulu agar layer cache efektif
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-interaction

COPY . .
RUN composer dump-autoload --optimize --no-dev \
    && mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && chmod +x docker/start.sh \
    && mkdir -p /var/run/apache2 /var/lock/apache2 /var/log/apache2 \
    && chown -R user:user /var/www/html /var/run/apache2 /var/lock/apache2 /var/log/apache2 \
        /etc/apache2/ports.conf /etc/apache2/sites-available

ENV APP_ENV=production \
    APP_DEBUG=false \
    LOG_CHANNEL=stderr \
    PORT=7860

USER user
EXPOSE 7860
CMD ["docker/start.sh"]
