FROM php:8.4-cli-alpine
COPY --from=composer /usr/bin/composer /usr/bin/composer
COPY . /usr/src/myapp
WORKDIR /usr/src/myapp
RUN apk add zip unzip php-zip
RUN composer install

CMD [ "composer", "static" ]
