# ==============================
# Base image
# ==============================
FROM php:8.1-fpm

# ==============================
# System dependencies
# ==============================
RUN apt-get update --fix-missing && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    libssl-dev \
    pkg-config \
    zlib1g-dev \
    libcurl4-openssl-dev \
    libpcre2-dev \
    libevent-dev \
    nodejs \
    npm \
    default-mysql-client \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# Add ping utility for debugging
RUN apt-get update && apt-get install -y iputils-ping && apt-get clean && rm -rf /var/lib/apt/lists/*

# ==============================
# PHP extensions
# ==============================
RUN docker-php-ext-install \
    pdo_mysql \
    mbstring \
    exif \
    pcntl \
    bcmath \
    gd

# ==============================
# Swoole
# ==============================
RUN pecl install swoole \
    && docker-php-ext-enable swoole

# ==============================
# Composer
# ==============================
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# ==============================
# Working directory
# ==============================
WORKDIR /var/www/backend

# ==============================
# Copy backend code
# ==============================
COPY ./backend /var/www/backend

# ==============================
# Ensure Laravel runtime directories exist
# ==============================
RUN mkdir -p storage/framework/{cache,views,sessions} bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap \
    && chmod -R 775 storage bootstrap

# ==============================
# Backend dependencies
# ==============================
RUN composer install --no-interaction --prefer-dist

# ==============================
# Generate Laravel key
# ==============================
RUN php artisan key:generate

# ==============================
# Install Laravel Boost (optional, build time)
# ==============================
RUN composer require laravel/boost --dev \
    && php artisan boost:install || echo "Boost may require runtime tweaks"

# ==============================
# Copy frontend code
# ==============================
WORKDIR /var/www/frontend
COPY ./frontend /var/www/frontend

# ==============================
# Frontend dependencies
# ==============================
RUN npm install \
    && npm install vite --save-dev

# Make vite available in PATH
ENV PATH="/var/www/frontend/node_modules/.bin:$PATH"

# ==============================
# Verify vite
# ==============================
RUN vite --version

# ==============================
# Expose ports
# ==============================
EXPOSE 8000 3000

# ==============================
# Entrypoint: ensure runtime directories exist on container start
# ==============================
COPY ./backend/docker-entrypoint.sh /usr/local/bin/docker-entrypoint.sh
RUN chmod +x /usr/local/bin/docker-entrypoint.sh
ENTRYPOINT ["docker-entrypoint.sh"]

# ==============================
# Default command: run backend + frontend dev servers
# ==============================
CMD ["sh", "-c", "php /var/www/backend/artisan serve --host=0.0.0.0 --port=8000 & npm run dev --prefix /var/www/frontend -- --host 0.0.0.0 --port 3000"]
