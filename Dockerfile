FROM node:22-bookworm-slim AS node
FROM php:8.5-fpm-bookworm AS build

USER root
WORKDIR /app
COPY . .

# Source - https://stackoverflow.com/a/58694421
# Posted by ybenhssaien, modified by community. See post 'Timeline' for change history
# Retrieved 2026-12-18, License - CC BY-SA 4.0
COPY --from=composer:latest /usr/bin/composer /usr/local/bin/composer

RUN apt-get update \
    && apt-get install -y --no-install-recommends unzip \
    && rm -rf /var/lib/apt/lists/*

RUN composer install --no-interaction --prefer-dist

COPY --from=node /usr/local/bin/node /usr/local/bin/node
COPY --from=node /usr/local/lib/node_modules/npm /usr/local/lib/node_modules/npm
RUN ln -s /usr/local/lib/node_modules/npm/bin/npm-cli.js /usr/local/bin/npm \
    && node --version \
    && npm --version \
    && npm ci \
    && npm run build

FROM php:8.5-fpm-bookworm AS runtime
LABEL org.opencontainers.image.source="https://github.com/john-kick/john-track"
WORKDIR /app

COPY --from=build /app/artisan /app/composer.json ./
COPY --from=build /app/app ./app
COPY --from=build /app/bootstrap/*.php ./bootstrap/
COPY --from=build /app/config ./config
COPY --from=build /app/database ./database
COPY --from=build /app/public ./public
COPY --from=build /app/resources/views ./resources/views
COPY --from=build /app/routes ./routes
COPY --from=build /app/vendor ./vendor
COPY --from=build --chown=www-data:www-data /app/bootstrap/cache ./bootstrap/cache
COPY --from=build --chown=www-data:www-data /app/storage ./storage

USER www-data
EXPOSE 8080
ENTRYPOINT ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8080"]