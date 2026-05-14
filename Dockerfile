FROM php:8.5-cli

# System csomagok
RUN apt-get update && apt-get install -y \
    git \
    curl \
    unzip \
    zip \
    sqlite3 \
    libsqlite3-dev \
    nodejs \
    npm \
    && docker-php-ext-install pdo pdo_sqlite

# Composer telepítés
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Working directory
WORKDIR /var/www

# Laravel fájlok másolása
COPY . .

# PHP dependency install
RUN composer install

# Frontend dependency install
RUN npm install

# Jogosultságok
RUN chmod -R 775 storage bootstrap/cache

# Port
EXPOSE 8000
EXPOSE 5173

# Frontend build
RUN npm run build

# Laravel dev server indítás
CMD php artisan serve --host=0.0.0.0 --port=8000
