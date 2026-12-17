#!/usr/bin/env sh
set -e

PORT="${PORT:-10000}"

sed -ri "s/Listen [0-9]+/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:${PORT}>/g" /etc/apache2/sites-available/000-default.conf

cat > /var/www/html/.env <<EOF
CI_ENVIRONMENT = ${CI_ENVIRONMENT:-production}
app.baseURL = '${APP_BASE_URL:-http://localhost:10000/}'
app.forceGlobalSecureRequests = false

database.default.hostname = ${DB_HOST:-127.0.0.1}
database.default.database = ${DB_DATABASE:-siram_tumbuh}
database.default.username = ${DB_USERNAME:-root}
database.default.password = '${DB_PASSWORD:-}'
database.default.DBDriver = MySQLi
database.default.DBPrefix =
database.default.port = ${DB_PORT:-3306}
EOF

mkdir -p /var/www/html/writable/cache \
         /var/www/html/writable/logs \
         /var/www/html/writable/session \
         /var/www/html/writable/uploads \
         /var/www/html/public/uploads

chown -R www-data:www-data /var/www/html/writable /var/www/html/public/uploads /var/www/html/.env
chmod -R 775 /var/www/html/writable /var/www/html/public/uploads

exec apache2-foreground
