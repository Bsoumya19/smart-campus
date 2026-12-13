
FROM php:8.2-apache
RUN docker-php-ext-install mysqli pdo pdo_mysql
RUN echo "output_buffering = 4096" > /usr/local/etc/php/conf.d/buffer.ini
COPY . /var/www/html/
RUN mkdir -p /var/www/html/uploads && chmod -R 777 /var/www/html/uploads
EXPOSE 80

