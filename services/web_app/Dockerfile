FROM php:7.3.10-fpm-alpine

MAINTAINER Hoang Ngoc Quy <ngocquyhoang3112@gmail.com>

RUN apk update
RUN apk add mariadb-client
RUN docker-php-ext-install pdo_mysql

RUN echo "upload_max_filesize = 32M;" >> /usr/local/etc/php/conf.d/php.ini
RUN echo "post_max_size = 64M;" >> /usr/local/etc/php/conf.d/php.ini
