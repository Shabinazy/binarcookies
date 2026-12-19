FROM php:8.4-apache
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
RUN apt-get update && apt-get install -y --no-install-recommends unzip libonig-dev libsqlite3-dev \
    && docker-php-ext-install pdo_mysql \
    && php -r 'exit(extension_loaded("pdo_sqlite") && extension_loaded("mbstring") ? 0 : 1);' \
    && a2enmod rewrite headers \
    && rm -rf /var/lib/apt/lists/*
WORKDIR /var/www/html
COPY . .
RUN mkdir -p bootstrap/cache storage/app/private storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs public/uploads/produk \
    && COMPOSER_ALLOW_SUPERUSER=1 composer install --no-dev --no-interaction --no-progress --prefer-dist --optimize-autoloader \
    && chown -R www-data:www-data storage bootstrap/cache database public/uploads \
    && cp deploy/site.conf /etc/apache2/sites-available/000-default.conf \
    && printf 'expose_php=Off\nupload_max_filesize=3M\npost_max_size=4M\ndisplay_errors=Off\n' > /usr/local/etc/php/conf.d/binar.ini
ENV APP_ENV=production APP_DEBUG=false APP_NAME=BinarCookies APP_LOCALE=id DB_CONNECTION=sqlite SESSION_DRIVER=file CACHE_STORE=file QUEUE_CONNECTION=sync LOG_CHANNEL=stderr MAIL_MAILER=log
EXPOSE 8080
CMD ["sh", "deploy/start.sh"]
