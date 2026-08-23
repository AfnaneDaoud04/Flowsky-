FROM php:8.2-cli

# Dépendances système + extensions PHP nécessaires (pgsql car Render fournit du PostgreSQL gratuit)
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libpq-dev \
    libzip-dev \
    && docker-php-ext-install pdo pdo_pgsql zip

# Installer Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app
COPY . .

RUN composer install --no-dev --optimize-autoloader --no-interaction

# Render fournit le port à écouter via la variable $PORT (dynamique, ne pas la coder en dur)
EXPOSE 10000

# Au démarrage : joue les migrations (sans danger de les rejouer, Laravel les ignore si déjà appliquées),
# puis lance le serveur sur le port fourni par Render.
CMD php artisan config:clear && \
    php artisan migrate --force && \
    php artisan serve --host=0.0.0.0 --port=${PORT:-10000}
