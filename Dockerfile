FROM php:8.2-cli

RUN docker-php-ext-install mysqli

WORKDIR /Learn
COPY . /Learn