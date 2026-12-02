#!/bin/sh
set -e
cd /var/www/html

# Koneksi SSL ke database cloud (TiDB Cloud mewajibkan TLS).
# - DB_CA_CERT berisi sertifikat CA khusus (bila penyedia memberikannya), atau
# - DB_SSL=true memakai bundel CA sistem (cukup untuk TiDB Cloud Starter).
if [ -n "$DB_CA_CERT" ]; then
    printf '%s\n' "$DB_CA_CERT" > /var/www/html/storage/db-ca.pem
    export MYSQL_ATTR_SSL_CA=/var/www/html/storage/db-ca.pem
elif [ "$DB_SSL" = "true" ]; then
    export MYSQL_ATTR_SSL_CA=/etc/ssl/certs/ca-certificates.crt
fi

# Apache mendengarkan port yang diberikan hosting (default 7860 untuk Hugging Face).
# Ditulis ulang tanpa "sed -i" karena container berjalan sebagai user non-root.
PORT="${PORT:-7860}"
printf 'Listen %s\n' "$PORT" > /etc/apache2/ports.conf
VHOST=/etc/apache2/sites-available/000-default.conf
ISI=$(sed "s/<VirtualHost \*:[0-9]*>/<VirtualHost *:${PORT}>/" "$VHOST")
printf '%s\n' "$ISI" > "$VHOST"

php artisan config:clear
php docker/create-db.php
php artisan migrate --force
php artisan app:seed-jika-kosong
php artisan config:cache
php artisan route:cache
php artisan view:cache

exec apache2-foreground
