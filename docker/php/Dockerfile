FROM php:fpm-alpine

ARG UID=1000
ARG GID=1000

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

RUN apk add --no-cache \
        bash \
        curl \
        git \
        icu-data-full \
        unzip \
    && apk add --no-cache --virtual .build-deps \
        $PHPIZE_DEPS \
        freetype-dev \
        icu-dev \
        libjpeg-turbo-dev \
        libpng-dev \
        libpq-dev \
        libwebp-dev \
        libzip-dev \
        linux-headers \
        oniguruma-dev \
        shadow \
    && docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp \
    && docker-php-ext-install -j"$(nproc)" \
        bcmath \
        exif \
        gd \
        intl \
        mbstring \
        pcntl \
        pdo_pgsql \
        pgsql \
        zip \
    && if ! php -m | grep -qi "opcache"; then \
        docker-php-ext-install -j"$(nproc)" opcache; \
       fi \
    && runDeps="$( \
        scanelf --needed --nobanner --format '%n#p' --recursive /usr/local/lib/php/extensions \
            | tr ',' '\n' \
            | sort -u \
            | awk 'system("[ -e /usr/local/lib/" $1 " ]") == 0 { next } { print "so:" $1 }' \
    )" \
    && apk add --no-cache --virtual .phpext-rundeps $runDeps \
    && groupmod -o -g "${GID}" www-data \
    && usermod -o -u "${UID}" -g "${GID}" www-data \
    && mkdir -p /tmp/composer /var/www/html \
    && chown -R www-data:www-data /tmp/composer /var/www/html \
    && apk del .build-deps

ENV COMPOSER_HOME=/tmp/composer

WORKDIR /var/www/html

USER www-data

EXPOSE 9000

CMD ["php-fpm"]
