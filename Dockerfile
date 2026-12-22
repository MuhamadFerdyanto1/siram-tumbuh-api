FROM php:8.3-apache

RUN apt-get update && apt-get install -y --no-install-recommends \
    ca-certificates \
    git \
    unzip \
    libicu-dev \
    libfreetype6-dev \
    libjpeg62-turbo-dev \
    libpng-dev \
    libzip-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) intl mysqli pdo_mysql gd zip opcache \
    && a2enmod rewrite headers \
    && rm -rf /var/lib/apt/lists/*

ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf \
    && sed -ri -e 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf \
    && echo "ServerName localhost" >> /etc/apache2/apache2.conf

RUN { \
    echo 'upload_max_filesize=10M'; \
    echo 'post_max_size=12M'; \
    echo 'memory_limit=256M'; \
    } > /usr/local/etc/php/conf.d/ci4-prod.ini

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

RUN useradd -m -u 1000 user \
    && sed -ri -e 's/export APACHE_RUN_USER=www-data/export APACHE_RUN_USER=user/g' \
               -e 's/export APACHE_RUN_GROUP=www-data/export APACHE_RUN_GROUP=user/g' /etc/apache2/envvars

WORKDIR /var/www/html

COPY composer.json composer.lock* ./
RUN composer install --no-dev --optimize-autoloader --prefer-dist --no-interaction

COPY . .

RUN mkdir -p writable/cache writable/logs writable/session writable/uploads \
        public/uploads public/uploads/avatars public/uploads/thumbnails \
        /var/run/apache2 /var/lock/apache2 /var/log/apache2 \
    && touch /var/www/html/.env \
    && chown -R 1000:1000 /var/www/html /etc/apache2/ports.conf /etc/apache2/sites-available/000-default.conf \
        /var/run/apache2 /var/lock/apache2 /var/log/apache2 \
    && chmod -R 775 /var/www/html/writable /var/www/html/public/uploads \
    && chmod 664 /var/www/html/.env /etc/apache2/ports.conf /etc/apache2/sites-available/000-default.conf \
    && chmod -R 777 /var/run/apache2 /var/lock/apache2 /var/log/apache2

COPY docker-entrypoint.sh /usr/local/bin/docker-entrypoint.sh
RUN sed -i 's/\r$//' /usr/local/bin/docker-entrypoint.sh && chmod +x /usr/local/bin/docker-entrypoint.sh

ENV PORT=7860

USER 1000

EXPOSE 7860

ENTRYPOINT ["/usr/local/bin/docker-entrypoint.sh"]
