FROM php:8.1-fpm

# -----------------------------
# System dependencies
# -----------------------------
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
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# -----------------------------
# PHP extensions
# -----------------------------
RUN docker-php-ext-install \
    pdo_mysql \
    mbstring \
    exif \
    pcntl \
    bcmath \
    gd

# -----------------------------
# Swoole
# -----------------------------
RUN pecl install swoole \
    && docker-php-ext-enable swoole

# -----------------------------
# Composer
# -----------------------------
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# -----------------------------
# Working directory
# -----------------------------
WORKDIR /var/www

# -----------------------------
# Copy source code
# -----------------------------
COPY ./backend /var/www/backend
COPY ./frontend /var/www/frontend

# -----------------------------
# Backend dependencies
# -----------------------------
WORKDIR /var/www/backend
RUN composer install --no-interaction --prefer-dist
RUN php artisan key:generate

# -----------------------------
# Frontend dependencies
# -----------------------------
WORKDIR /var/www/frontend
RUN npm install
RUN npm install vite --save-dev

# Make vite available in PATH
ENV PATH="/var/www/frontend/node_modules/.bin:$PATH"

# Verify vite
RUN vite --version

# -----------------------------
# Ports
# -----------------------------
EXPOSE 8000 3000

# -----------------------------
# Startup
# -----------------------------
CMD ["sh", "-c", "php /var/www/backend/artisan serve --host=0.0.0.0 --port=8000 & npm run dev --prefix /var/www/frontend -- --host 0.0.0.0 --port 3000"]
