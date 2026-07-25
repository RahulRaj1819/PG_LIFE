FROM php:8.2-apache

# Fix Apache MPM module conflict (disable mpm_event/mpm_worker, enable mpm_prefork)
RUN a2dismod mpm_event mpm_worker 2>/dev/null || true && \
    a2enmod mpm_prefork rewrite && \
    # Ensure no other MPM modules are loaded
    rm -f /etc/apache2/mods-enabled/mpm_*.load 2>/dev/null || true && \
    # Re-enable only mpm_prefork
    ln -sf ../mods-available/mpm_prefork.load /etc/apache2/mods-enabled/mpm_prefork.load || true

# Install SQLite3 development libraries and PHP PDO extensions
RUN apt-get update && apt-get install -y --no-install-recommends \
    libsqlite3-dev \
    sqlite3 \
    && docker-php-ext-install pdo pdo_sqlite pdo_mysql \
    && rm -rf /var/lib/apt/lists/*

# Set working directory
WORKDIR /var/www/html

# Copy project files
COPY . /var/www/html/

# Set correct permissions for SQLite database read/write
RUN chown -R www-data:www-data /var/www/html && \
    chmod -R 775 /var/www/html

EXPOSE 80

CMD ["apache2-foreground"]
