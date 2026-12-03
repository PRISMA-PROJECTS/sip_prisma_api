FROM composer:2 AS composer

FROM php:8.5.13-fpm-bookworm

LABEL maintainer="PRISMA-PROJECTS"
LABEL description="PHP-FPM Runtime for SIP Prisma API"

ENV TZ=America/Bogota

WORKDIR /var/www/html

# Dependencias del sistema
RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        ca-certificates \
        curl \
        git \
        unzip \
        tzdata \
        libicu-dev \
        libzip-dev \
        libonig-dev \
    && rm -rf /var/lib/apt/lists/*

# Extensiones PHP adicionales
RUN set -eux; \
    for extension in pdo_mysql intl mbstring zip opcache; do \
        if ! php -m | grep -Fxiq "$extension" \
            && ! { [ "$extension" = "opcache" ] \
                && php -m | grep -Fxiq "Zend OPcache"; }; then \
            docker-php-ext-install -j2 "$extension"; \
        fi; \
    done

# Composer
COPY --from=composer /usr/bin/composer /usr/local/bin/composer

# Configuraciones PHP
COPY docker/php/php.ini /usr/local/etc/php/conf.d/99-prisma.ini

COPY docker/php/opcache.ini /usr/local/etc/php/conf.d/99-opcache.ini

# Configuracion PHP-FPM
COPY docker/php/www.conf /usr/local/etc/php-fpm.d/zz-prisma.conf

EXPOSE 9000

CMD ["php-fpm"]
