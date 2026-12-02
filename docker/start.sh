#!/bin/sh
set -e
cd /var/www/html

# Sertifikat CA database (Aiven MySQL mewajibkan SSL).
# Isi variabel DB_CA_CERT di Render dengan isi file ca.pem dari Aiven.
if [ -n "$DB_CA_CERT" ]; then
    printf '%s\n' "$DB_CA_CERT" > /var/www/html/storage/db-ca.pem
    export MYSQL_ATTR_SSL_CA=/var/www/html/storage/db-ca.pem
fi

# Apache mendengarkan port yang diberikan hosting
sed -i "s/^Listen .*/Listen ${PORT:-10000}/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:[0-9]*>/<VirtualHost *:${PORT:-10000}>/" /etc/apache2/sites-available/000-default.conf

php artisan config:clear
php artisan migrate --force
php artisan app:seed-jika-kosong
php artisan config:cache
php artisan route:cache
php artisan view:cache

chown -R www-data:www-data storage bootstrap/cache
exec apache2-foreground
