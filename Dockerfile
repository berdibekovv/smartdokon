FROM node:20-alpine AS assets
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci
COPY . .
RUN npm run build

FROM php:8.2-cli
WORKDIR /app
ENV PORT=8000

RUN apt-get update && apt-get install -y git unzip libpq-dev libzip-dev && docker-php-ext-install pdo_pgsql pgsql zip && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY . /app
COPY --from=assets /app/public/build /app/public/build

RUN mkdir -p storage/framework/sessions storage/framework/views storage/framework/cache storage/framework/testing storage/logs bootstrap/cache && chmod -R ug+rwx storage bootstrap/cache
RUN composer install --no-dev --prefer-dist --optimize-autoloader --no-interaction

EXPOSE 8000
CMD ["sh", "-c", "php artisan migrate --force && php artisan optimize && php -S 0.0.0.0:${PORT:-8000} -t public public/index.php"]
