FROM php:8.5-fpm-alpine

RUN apk add --no-cache \
    git \
    zip \
    unzip \
    libzip-dev \
    icu-dev \
    linux-headers \
    && docker-php-ext-install \
    intl \
    zip

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

RUN adduser -D -u 1000 appuser

WORKDIR /var/www/html

USER appuser

EXPOSE 9000

CMD ["php-fpm"]
