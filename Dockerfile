# Dockerfile
FROM php:8.1-fpm


# Instale extensões adicionais do PHP, se necessário
RUN mkdir -p /run/php && chown www-data:www-data /run/php
RUN docker-php-ext-install mysqli
RUN docker-php-ext-install pdo_mysql

# Copie os arquivos de configuração do PHP e PHP-FPM
COPY ./conf/php/php.ini /usr/local/etc/php/conf.d/custom.ini
COPY ./conf/php-fpm/php-fpm.conf /usr/local/etc/php-fpm.conf
COPY ./conf/php-fpm/pool.d /usr/local/etc/php-fpm.d

WORKDIR /var/www/html

CMD ["php-fpm"]
