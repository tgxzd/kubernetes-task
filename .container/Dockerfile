# ============================================
# Stage 1: Dependencies
# ============================================
FROM composer:latest AS dependencies

WORKDIR /app

# Copy composer files and install in one layer
COPY composer.json composer.lock ./
RUN composer install \
    --no-dev \
    --no-scripts \
    --no-autoloader \
    --prefer-dist \
    --optimize-autoloader \
    --no-interaction \
    && rm -rf /root/.composer

# ============================================
# Stage 2: Build
# ============================================
FROM composer:latest AS build

WORKDIR /app

# Install Node.js for asset building (Alpine compatible)
RUN apk add --no-cache nodejs npm

# Copy dependencies from previous stage
COPY --from=dependencies /app /app

# Copy application files
COPY . .

# Install npm dependencies and build assets
RUN npm install && npm run build

# Generate autoloader
RUN composer dump-autoload --optimize --classmap-authoritative

# ============================================
# Stage 3: PHP-FPM Production
# ============================================
FROM php:8.2-fpm-alpine AS php-fpm

# Install dependencies and PHP extensions in one layer
RUN apk add --no-cache \
    curl \
    libpng-dev \
    libzip-dev \
    icu-dev \
    postgresql-dev \
    oniguruma-dev \
    && docker-php-ext-install \
        pdo \
        pdo_pgsql \
        mbstring \
        bcmath \
        gd \
        zip \
        intl \
        opcache \
    && apk del --purge \
        libpng-dev \
        libzip-dev \
        icu-dev \
        postgresql-dev \
        oniguruma-dev \
    && rm -rf /var/cache/apk/*

# Configure PHP
COPY .container/php/php.ini $PHP_INI_DIR/conf.d/custom.ini
COPY .container/php/opcache.ini $PHP_INI_DIR/conf.d/opcache.ini

# Create non-root user
RUN addgroup -g 1000 app && \
    adduser -D -u 1000 -G app app

# Set working directory
WORKDIR /var/www/html

# Copy from build stage
COPY --from=build --chown=app:app /app /var/www/html

# Set permissions
RUN chmod -R 755 /var/www/html/storage \
    && chmod -R 755 /var/www/html/bootstrap/cache

# Switch to app user
USER app

EXPOSE 9000

CMD ["php-fpm"]

# ============================================
# Stage 4: Production (Nginx + PHP-FPM)
# ============================================
FROM php:8.2-fpm-alpine AS production

# Install nginx, supervisor, curl and runtime dependencies
RUN apk add --no-cache \
    nginx \
    supervisor \
    curl \
    libpng \
    libzip \
    icu-libs \
    libpq \
    oniguruma \
    libpng-dev \
    libzip-dev \
    icu-dev \
    postgresql-dev \
    oniguruma-dev \
    && docker-php-ext-install \
        pdo \
        pdo_pgsql \
        mbstring \
        bcmath \
        gd \
        zip \
        intl \
        opcache \
    && apk del --purge \
        libpng-dev \
        libzip-dev \
        icu-dev \
        postgresql-dev \
        oniguruma-dev \
    && rm -rf /var/cache/apk/*

# Copy PHP configuration
COPY .container/php/php.ini $PHP_INI_DIR/conf.d/custom.ini
COPY .container/php/opcache.ini $PHP_INI_DIR/conf.d/opcache.ini

# Copy nginx configuration
COPY .container/nginx/default.conf /etc/nginx/http.d/default.conf

# Copy supervisor configuration
COPY .container/supervisord.conf /etc/supervisor/conf.d/supervisord.conf

# Create non-root user
RUN addgroup -g 1000 app && \
    adduser -D -u 1000 -G app app

# Set working directory
WORKDIR /var/www/html

# Copy application from build stage
COPY --from=build --chown=app:app /app /var/www/html

# Set permissions for PHP-FPM (runs as www-data)
RUN chown -R www-data:www-data /var/www/html/storage \
    && chown -R www-data:www-data /var/www/html/bootstrap/cache \
    && chmod -R 775 /var/www/html/storage \
    && chmod -R 775 /var/www/html/bootstrap/cache

# Create supervisor log directory
RUN mkdir -p /var/log/supervisor

# Expose ports
EXPOSE 80

# Add healthcheck
HEALTHCHECK --interval=30s --timeout=3s --start-period=10s --retries=3 \
    CMD curl -f http://localhost:80/ || exit 1

# Run supervisor
CMD ["/usr/bin/supervisord", "-c", "/etc/supervisor/conf.d/supervisord.conf"]
