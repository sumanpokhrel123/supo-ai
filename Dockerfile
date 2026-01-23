# Supo AI Chat Application
# Uses PHP 8.2 with Apache
# Project structure: supo-ai/public/index.php and supo-ai/public/chat.php

FROM php:8.2-apache

# Install required packages
RUN apt-get update && apt-get install -y \
    curl \
    libcurl4-openssl-dev \
    pkg-config \
    && rm -rf /var/lib/apt/lists/*

# Enable PHP curl extension
RUN docker-php-ext-install curl

# Enable Apache modules
RUN a2enmod rewrite
RUN a2enmod headers

# Copy all files from public folder to Apache's web root
COPY ./public/ /var/www/html/

# Set proper permissions for Apache
RUN chown -R www-data:www-data /var/www/html
RUN chmod -R 755 /var/www/html

# Expose port 80
EXPOSE 80

# Start Apache server
CMD ["apache2-foreground"]
