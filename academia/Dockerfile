FROM php:8.4-apache
WORKDIR /var/www/html
RUN docker-php-ext-install pdo

RUN docker-php-ext-install pdo_mysql

RUN apt-get update && apt-get install -y libicu-dev unzip \
    && docker-php-ext-install intl

RUN a2enmod rewrite

COPY docker/apache.conf /etc/apache2/sites-available/000-default.conf

COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
COPY composer.json composer.lock ./
RUN composer install --no-interaction --prefer-dist --no-progress --no-scripts

COPY . .
RUN composer dump-autoload --optimize --no-interaction

CMD ["apache2-foreground"]
