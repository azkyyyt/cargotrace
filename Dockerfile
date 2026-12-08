FROM php:8.2-fpm-alpine

# Install system dependencies & PHP extensions (MySQL, PostgreSQL/Supabase, SQLite, Zip)
RUN apk add --no-cache \
    nginx \
    supervisor \
    curl \
    libpng-dev \
    libxml2-dev \
    libzip-dev \
    zip \
    unzip \
    sqlite-dev \
    postgresql-dev \
    oniguruma-dev \
    && docker-php-ext-install pdo pdo_mysql pdo_pgsql pgsql pdo_sqlite mbstring bcmath zip

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Copy application files
COPY . .

# Install PHP dependencies
RUN composer install --no-dev --optimize-autoloader --no-interaction

# Normalize line endings & set storage and bootstrap cache permissions
RUN sed -i 's/\r$//' entrypoint.sh && chown -R www-data:www-data storage bootstrap/cache && chmod +x entrypoint.sh

EXPOSE 8000

CMD ["sh", "./entrypoint.sh"]
