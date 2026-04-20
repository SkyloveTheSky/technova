FROM php:8.2-fpm

RUN apt-get update --fix-missing && apt-get install -y \
    libzip-dev \
    libpng-dev \
    libjpeg62-turbo-dev \
    libwebp-dev \
    libxml2-dev \
    libonig-dev \
    libcurl4-openssl-dev \
    libicu-dev \
    unzip \
    && docker-php-ext-configure gd \
        --with-jpeg \
        --with-webp \
    && docker-php-ext-install \
        pdo_mysql \
        zip \
        gd \
        mbstring \
        xml \
        curl \
        intl \
        bcmath \
        opcache \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

RUN echo "upload_max_filesize=128M" > /usr/local/etc/php/conf.d/prestashop.ini \
    && echo "post_max_size=128M" >> /usr/local/etc/php/conf.d/prestashop.ini \
    && echo "memory_limit=256M" >> /usr/local/etc/php/conf.d/prestashop.ini \
    && echo "max_execution_time=300" >> /usr/local/etc/php/conf.d/prestashop.ini

WORKDIR /var/www/html

RUN chown -R www-data:www-data /var/www/html