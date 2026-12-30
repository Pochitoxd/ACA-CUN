# 1. Librerías de PHP
FROM composer:2 AS librerias
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-interaction --ignore-platform-reqs
COPY . .
RUN composer dump-autoload --no-dev --no-scripts --optimize

# 2. Hojas de estilo y JavaScript
FROM node:24-alpine AS interfaz
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci --no-audit --no-fund
COPY vite.config.js tailwind.config.js postcss.config.js ./
COPY resources ./resources
# Tailwind revisa las vistas de paginación de Laravel
COPY --from=librerias /app/vendor/laravel/framework/src/Illuminate/Pagination ./vendor/laravel/framework/src/Illuminate/Pagination
RUN npm run build

# 3. Imagen final: sin Composer, Node ni librerías de desarrollo
FROM php:8.3-apache
RUN apt-get update && apt-get upgrade -y && rm -rf /var/lib/apt/lists/* \
    && docker-php-ext-install pdo_mysql opcache \
    && a2enmod rewrite \
    && a2disconf other-vhosts-access-log \
    && mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"
COPY docker/php.ini "$PHP_INI_DIR/conf.d/aca-cun.ini"
COPY docker/apache.conf /etc/apache2/sites-available/000-default.conf
RUN echo 'Listen 8080' > /etc/apache2/ports.conf

WORKDIR /var/www/html
COPY --from=librerias /app .
COPY --from=interfaz /app/public/build ./public/build
RUN mkdir -p storage/logs storage/framework/cache/data storage/framework/sessions storage/framework/views bootstrap/cache \
    && chmod +x docker/entrada.sh \
    && chown -R www-data:www-data storage bootstrap/cache

ARG APP_VERSION=local
ENV APP_VERSION=$APP_VERSION

USER www-data
EXPOSE 8080
HEALTHCHECK --interval=10s --timeout=5s --start-period=30s --retries=5 CMD curl -fsS http://localhost:8080/health || exit 1
ENTRYPOINT ["docker/entrada.sh"]
CMD ["apache2-foreground"]
