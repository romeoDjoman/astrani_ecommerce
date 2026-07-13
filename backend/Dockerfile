FROM dunglas/frankenphp:php8.3-alpine

# Add bash and other dependencies
RUN apk add --no-cache \
    bash \
    curl \
    git \
    nodejs \
    npm \
    libzip-dev \
    libpng-dev \
    icu-dev

# Install PHP extensions
RUN install-php-extensions \
    pdo_mysql \
    zip \
    gd \
    intl \
    opcache

WORKDIR /app

# Copy composer files
COPY composer.json composer.lock ./

# Install dependencies
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist

# Copy application files
COPY . .

# Generate autoloader
RUN composer dump-autoload --optimize

# Optimize configuration
RUN php artisan config:cache \
    && php artisan route:cache \
    && php artisan view:cache \
    && php artisan event:cache \
    && php artisan filament:cache-components

# Set permissions
RUN chown -R root:root /app/storage /app/bootstrap/cache

# Environment variables for Cloud Run / FrankenPHP
ENV SERVER_NAME=":8080"
ENV APP_ENV="production"
ENV APP_DEBUG="false"

EXPOSE 8080

CMD ["frankenphp", "php-server", "--domain", "localhost"]
