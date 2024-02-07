# Dockerfile
FROM php:8.1-fpm

# Instale extensões adicionais do PHP, se necessário
RUN mkdir -p /run/php && chown www-data:www-data /run/php
RUN docker-php-ext-install mysqli pdo_mysql

# Instalar Xdebug
RUN pecl install xdebug-3.1.2 && docker-php-ext-enable xdebug

# Configurações do Xdebug
RUN { \
        echo "xdebug.mode=debug"; \
        echo "xdebug.start_with_request=yes"; \
        echo "xdebug.client_host=host.docker.internal"; \
        echo "xdebug.client_port=9003"; \
        echo "zend_extension=/usr/local/lib/php/extensions/no-debug-non-zts-20210902/xdebug.so"; \
        echo "xdebug.log=/var/www/html/logs/xdebug.log"; \
    } > /usr/local/etc/php/conf.d/docker-php-ext-xdebug.ini

# Copie os arquivos de configuração do PHP e PHP-FPM
COPY ./conf/php/php.ini /usr/local/etc/php/conf.d/custom.ini
COPY ./conf/php-fpm/php-fpm.conf /usr/local/etc/php-fpm.conf
COPY ./conf/php-fpm/pool.d /usr/local/etc/php-fpm.d

WORKDIR /var/www/html

CMD ["php-fpm"]
