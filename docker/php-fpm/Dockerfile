FROM php:8.4-fpm-alpine

LABEL maintainer="A. Farrapeira"

RUN apk add --update --no-cache \
    libzip-dev \
    libpng-dev \
    libjpeg-turbo-dev \
    libwebp-dev \
    libxpm-dev \
    libpq-dev \
    libxml2-dev \
    zip \
    icu-dev \
    icu-data-full \
    gcc \
    musl-dev \
    make \
    curl-dev  \
    openssl-dev \
    openssl \
    libxrender \
    libxext \
    fontconfig \
    freetype \
    libssl3 \
    ttf-freefont \
    ttf-liberation \
;

# Install PHP extensions and Composer
RUN docker-php-ext-configure pgsql -with-pgsql=/usr/local/pgsql \
  && docker-php-ext-install -j$(nproc) \
    zip \
    opcache \
    gd \
    intl \
    pdo \
    pdo_pgsql \
    && { find /usr/local/lib -type f -print0 | xargs -0r strip --strip-all -p 2>/dev/null || true; } \
    && curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer \
;

COPY symfony.ini /etc/php8/conf.d/
COPY symfony.ini /etc/php8/cli/conf.d/
COPY symfony.ini /usr/local/etc/php/conf.d/

COPY xdebug.ini  /etc/php8/conf.d/

COPY symfony.pool.conf /etc/php8/php-fpm.d/

CMD ["php-fpm"]

WORKDIR /var/www/symfony
EXPOSE 9000
