# Use the official PHP image with Apache
FROM php:8.2-apache

# Set working directory inside the container
WORKDIR /var/www/html

# Copy your project files into the container
COPY . /var/www/html/

# Enable Apache mod_rewrite (commonly needed for PHP apps)
RUN a2enmod rewrite

# Install required PHP extensions (e.g., MySQL)
RUN docker-php-ext-install mysqli pdo pdo_mysql

# Set proper permissions (optional)
RUN chown -R www-data:www-data /var/www/html

# Expose port 80 for web access
EXPOSE 80

# Start Apache in the foreground
CMD ["apache2-foreground"]
