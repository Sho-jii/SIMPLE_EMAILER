FROM php:8.2-apache

# Install system dependencies and PostgreSQL extension
RUN apt-get update \
    && apt-get install -y --no-install-recommends \
       ca-certificates \
       libpq-dev \
       libcurl4-openssl-dev \
    && docker-php-ext-install pdo pdo_mysql pdo_pgsql curl \
    && rm -rf /var/lib/apt/lists/*

# Enable Apache mod_rewrite
RUN a2enmod rewrite

# Allow .htaccess overrides
RUN sed -i '/<Directory \/var\/www\/>/,/<\/Directory>/ s/AllowOverride None/AllowOverride All/' /etc/apache2/apache2.conf

# Copy app files
COPY . /var/www/html/

# Fix permissions
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html

# Expose port 80
EXPOSE 80

# Start Apache
CMD ["apache2-foreground"]
