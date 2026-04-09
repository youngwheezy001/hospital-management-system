# Use an official PHP Runtime with Apache
FROM php:8.1-apache

# Install MySQLi extension for PHP
RUN docker-php-ext-install mysqli && docker-php-ext-enable mysqli

# Enable Apache Mod Rewrite
RUN a2enmod rewrite

# Set the working directory to the web root
WORKDIR /var/www/html

# Copy the current directory contents into the container
COPY . /var/www/html/

# Expose port 80
EXPOSE 80
