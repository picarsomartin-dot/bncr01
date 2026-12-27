FROM php:8.3-apache
RUN apt-get update && apt-get install -y libsqlite3-dev && docker-php-ext-install pdo_sqlite && a2enmod rewrite headers && rm -rf /var/lib/apt/lists/*
COPY . /var/www/html
RUN mkdir -p /var/www/html/datos && chown -R www-data:www-data /var/www/html && chmod -R 777 /var/www/html/datos
COPY start.sh /start.sh
RUN chmod +x /start.sh
EXPOSE 80
CMD ["/start.sh"]