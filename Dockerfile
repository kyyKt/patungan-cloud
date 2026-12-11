FROM php:8.2-apache

RUN apt-get update && apt-get install -y \
    libpq-dev libpng-dev libzip-dev zip unzip git curl \
    && docker-php-ext-install pdo pdo_pgsql gd zip

RUN a2enmod rewritegit remote add origin https://github.com/kyyKt/patungan-cloud.git
ENV APACHE_DOCUMENT_ROOT /var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf
RUN sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
COPY . .

RUN composer install --no-dev --optimize-autoloader
RUN chown -R www-data:www-data storage bootstrap/cache

EXPOSE 80
CMD php artisan migrate --force && apache2-foreground
