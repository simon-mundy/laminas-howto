# Builds both example applications into one image, served by FrankenPHP (Caddy with PHP built in).
FROM dunglas/frankenphp:1-php8.4 AS base
RUN install-php-extensions intl opcache

FROM base AS build
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
RUN apt-get update \
    && apt-get install --no-install-recommends --yes git unzip \
    && rm -rf /var/lib/apt/lists/*
WORKDIR /app/examples/forms
COPY examples/forms/shared shared
COPY examples/forms/mezzio mezzio
COPY examples/forms/mvc mvc
RUN for project in mezzio mvc; do \
        (cd "$project" && composer install --no-dev --classmap-authoritative --no-interaction --no-progress); \
    done

FROM base
COPY deploy/php.ini /usr/local/etc/php/conf.d/zz-demo.ini
COPY deploy/Caddyfile /etc/caddy/Caddyfile
COPY --from=build /app /app
ENV APP_DOMAIN=localhost
EXPOSE 8080
CMD ["frankenphp", "run", "--config", "/etc/caddy/Caddyfile"]
