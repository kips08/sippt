FROM php:8.3-fpm-alpine

ADD ./php/www.conf /usr/local/etc/php-fpm.d/www.conf

RUN addgroup -g 1000 laravel && adduser -G laravel -g laravel -s /bin/sh -D laravel

# Install system dependencies
RUN apk update \
    && apk add git \
    && apk add curl \
    && apk add openssh-server \
    && apk add zip \
    && apk add unzip \
    && apk add supervisor \
    && apk add nano

RUN docker-php-ext-install pdo pdo_mysql
RUN docker-php-ext-install mysqli && docker-php-ext-enable mysqli

RUN apk update \
    && apk add zlib-dev \
    && apk add libzip-dev \
    && apk add freetype-dev \
    && apk add libjpeg-turbo-dev
    
# RUN docker-php-ext-install zip

# RUN docker-php-ext-install mbstring 

# RUN apk add --no-cache libpng libpng-dev && docker-php-ext-install gd && apk del libpng-dev

RUN apk add --no-cache --virtual .build-deps \
        libxml2-dev \
        shadow \
        autoconf \
        g++ \
        make \
    && apk add --no-cache imagemagick-dev imagemagick \
    && pecl install imagick-beta \
    && apk del .build-deps

RUN apk add --no-cache libpng libpng-dev
RUN apk add --no-cache libjpeg freetype
RUN apk add --no-cache libjpeg-turbo-dev libwebp-dev zlib-dev libxpm-dev
RUN docker-php-ext-install gd 
RUN docker-php-ext-enable imagick
RUN docker-php-ext-install zip

RUN chown -R laravel:laravel /var/www/html

# Install Composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

WORKDIR /var/www/html
