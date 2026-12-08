FROM php:8.4-fpm-alpine AS base

RUN apk add --no-cache \
        nginx \
        ca-certificates \
        libpng \
        libjpeg-turbo \
        freetype \
        libxml2 \
        oniguruma \
    && apk add --no-cache --virtual .build-deps \
        $PHPIZE_DEPS \
        libpng-dev \
        libjpeg-turbo-dev \
        freetype-dev \
        libxml2-dev \
        oniguruma-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && for ext in pdo_mysql mbstring xml dom gd bcmath opcache; do \
        php -m | grep -qiE "^(Zend )?${ext}$" || docker-php-ext-install -j"$(nproc)" "${ext}"; \
    done \
    && apk del .build-deps

WORKDIR /var/www/html

FROM base AS builder

RUN apk add --no-cache nodejs npm unzip git
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

COPY . .

RUN composer install --no-dev --optimize-autoloader --no-interaction \
    && npm ci \
    && npm run build

FROM base AS runtime

COPY . .
COPY --from=builder /var/www/html/vendor ./vendor
COPY --from=builder /var/www/html/public/build ./public/build

COPY docker/nginx.conf.template /etc/nginx/http.d/default.conf.template
COPY docker/php.ini /usr/local/etc/php/conf.d/99-production.ini
COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh

RUN sed -i 's/\r$//' /usr/local/bin/entrypoint.sh \
    && chmod +x /usr/local/bin/entrypoint.sh \
    && rm -f bootstrap/cache/*.php \
    && mkdir -p storage/app/public/products storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache

EXPOSE 10000

CMD ["/usr/local/bin/entrypoint.sh"]
