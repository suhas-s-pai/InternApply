FROM php:8.3-apache

# Use production PHP configuration
RUN mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"

# Set Apache DocumentRoot to the public/ directory
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public

RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf \
    && a2enmod rewrite

WORKDIR /var/www/html

# Copy application directories so relative includes (../src/...) resolve cleanly
COPY public/ /var/www/html/public/
COPY src/ /var/www/html/src/

# Ensure Apache can read all application files
RUN chown -R www-data:www-data /var/www/html

EXPOSE 80

# Bind Apache to Render's dynamic $PORT (defaults to 80 for local Docker runs)
CMD ["sh", "-c", "sed -ri \"s/Listen 80/Listen ${PORT:-80}/g; s/<VirtualHost \\*:80>/<VirtualHost *:${PORT:-80}>/g\" /etc/apache2/ports.conf /etc/apache2/sites-available/000-default.conf && exec apache2-foreground"]
