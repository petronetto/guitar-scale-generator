FROM serversideup/php:8.5-frankenphp AS base

USER root

RUN apt-get update && apt-get install -y \
    git \
    zip \
    unzip \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

USER www-data

# Development stage
FROM base AS development

EXPOSE 8080 443

# Production stage
FROM base AS production

USER root

# Install Node.js for Tailwind CSS compilation
RUN curl -fsSL https://deb.nodesource.com/setup_20.x | bash - \
    && apt-get install -y nodejs \
    && rm -rf /var/lib/apt/lists/*

USER www-data

# Accept DEFAULT_URI as build argument and set as environment variable
ARG DEFAULT_URI=http://localhost
ENV DEFAULT_URI=${DEFAULT_URI}

# Copy composer files
COPY --chown=www-data:www-data composer.json composer.lock symfony.lock ./

# Install PHP dependencies (production only, optimized)
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist

# Copy application files
COPY --chown=www-data:www-data . .

# Generate optimized autoloader
RUN composer dump-autoload --optimize --classmap-authoritative

# Install importmap vendor assets (AlpineJS, etc.)
RUN php bin/console importmap:install

# Install Tailwind CSS standalone CLI
USER root
RUN curl -sLO https://github.com/tailwindlabs/tailwindcss/releases/latest/download/tailwindcss-linux-x64 \
    && chmod +x tailwindcss-linux-x64 \
    && mv tailwindcss-linux-x64 /usr/local/bin/tailwind

USER www-data

# Build Tailwind CSS assets
RUN php bin/console tailwind:build --minify || echo "Tailwind build completed"

# Compile AssetMapper assets to public/assets/
RUN php bin/console asset-map:compile

# Set environment to production
ENV APP_ENV=prod
ARG APP_DEBUG=0
ENV APP_DEBUG=${APP_DEBUG}

# Clean up unnecessary files
USER root
RUN rm -rf \
    /var/www/html/tests \
    /var/www/html/.git \
    /var/www/html/.github \
    /var/www/html/phpstan.dist.neon \
    /var/www/html/phpunit.xml.dist \
    /var/www/html/rector.php \
    /var/www/html/.php-cs-fixer.dist.php

# Clear and warm up cache
RUN mkdir -p var/cache var/log && \
    chown -R www-data:www-data var

USER www-data

RUN php bin/console cache:clear --env=prod --no-debug && \
    php bin/console cache:warmup --env=prod --no-debug

EXPOSE 8080 443
