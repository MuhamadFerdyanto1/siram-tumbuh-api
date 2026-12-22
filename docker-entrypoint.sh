#!/usr/bin/env sh
set -e

PORT="${PORT:-7860}"

echo "Listen ${PORT}" > /etc/apache2/ports.conf
sed -r "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:${PORT}>/g" /etc/apache2/sites-available/000-default.conf > /tmp/000-default.conf
cat /tmp/000-default.conf > /etc/apache2/sites-available/000-default.conf
rm -f /tmp/000-default.conf

cat > /var/www/html/.env <<EOF
CI_ENVIRONMENT = ${CI_ENVIRONMENT:-production}
app.baseURL = '${APP_BASE_URL:-http://localhost:7860/}'
app.forceGlobalSecureRequests = false

database.default.hostname = ${DB_HOST:-127.0.0.1}
database.default.database = ${DB_DATABASE:-siram_tumbuh}
database.default.username = ${DB_USERNAME:-root}
database.default.password = '${DB_PASSWORD:-}'
database.default.DBDriver = MySQLi
database.default.DBPrefix =
database.default.port = ${DB_PORT:-3306}

DB_SSL = ${DB_SSL:-false}
DB_SSL_VERIFY = ${DB_SSL_VERIFY:-false}
EOF

if [ -n "${DB_SSL_CA:-}" ]; then echo "DB_SSL_CA = '${DB_SSL_CA}'" >> /var/www/html/.env; fi
if [ -n "${ENCRYPTION_KEY:-}" ]; then echo "encryption.key = '${ENCRYPTION_KEY}'" >> /var/www/html/.env; fi
if [ -n "${SIRAM_API_KEY:-}" ]; then echo "SIRAM_API_KEY = '${SIRAM_API_KEY}'" >> /var/www/html/.env; fi
if [ -n "${MIDTRANS_SERVER_KEY:-}" ]; then echo "MIDTRANS_SERVER_KEY = '${MIDTRANS_SERVER_KEY}'" >> /var/www/html/.env; fi
if [ -n "${MIDTRANS_IS_PRODUCTION:-}" ]; then echo "MIDTRANS_IS_PRODUCTION = ${MIDTRANS_IS_PRODUCTION}" >> /var/www/html/.env; fi
if [ -n "${ALLOW_LEGACY_GOOGLE_LOGIN:-}" ]; then echo "ALLOW_LEGACY_GOOGLE_LOGIN = ${ALLOW_LEGACY_GOOGLE_LOGIN}" >> /var/www/html/.env; fi

mkdir -p /var/www/html/writable/cache \
         /var/www/html/writable/logs \
         /var/www/html/writable/session \
         /var/www/html/writable/uploads \
         /var/www/html/public/uploads \
         /var/www/html/public/uploads/avatars \
         /var/www/html/public/uploads/thumbnails

if [ "${AUTO_MIGRATE:-false}" = "true" ]; then
    echo "[entrypoint] Running database migrations..."
    php /var/www/html/spark migrate
fi

if [ "${AUTO_SEED:-false}" = "true" ]; then
    echo "[entrypoint] Running database seeders..."
    php /var/www/html/spark db:seed DatabaseSeeder
    php /var/www/html/spark db:seed SpkPlantDetailsSeeder
    php /var/www/html/spark db:seed AdaptiveRecommendationSeeder
fi

if [ "$(id -u)" = "0" ]; then
    chown -R www-data:www-data /var/www/html/writable /var/www/html/public/uploads /var/www/html/.env
fi
chmod -R 775 /var/www/html/writable /var/www/html/public/uploads 2>/dev/null || true

exec apache2-foreground
