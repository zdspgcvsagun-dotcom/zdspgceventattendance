# Create this file in: c:\xampp\htdocs\zdspgc-event-attendance\Dockerfile
FROM php:8.2-apache

# Install mysqli extension (required for your app)
RUN docker-php-ext-install mysqli

# Enable Apache mod_rewrite (optional but useful)
RUN a2enmod rewrite

# Copy all our files into the container's web root
COPY . /var/www/html/

# Set proper permissions (so Apache can read/write)
RUN chown -R www-data:www-data /var/www/html
RUN chmod -R 755 /var/www/html

# Expose port 80 (web traffic)
EXPOSE 80