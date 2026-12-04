FROM php:8.2-apache

# Dépendances système et extensions PHP nécessaires pour Laravel + MySQL/PostgreSQL
RUN apt-get update && apt-get install -y \
    git unzip libpq-dev libzip-dev libonig-dev \
    && docker-php-ext-install pdo pdo_mysql pdo_pgsql zip mbstring \
    && a2enmod rewrite

# Pointer Apache vers le dossier /public de Laravel
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf
RUN sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

# Composer et Node.js (pour Vite)
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
RUN curl -fsSL https://deb.nodesource.com/setup_20.x | bash - && apt-get install -y nodejs

WORKDIR /var/www/html
COPY . .

# Installation des dépendances PHP & build frontend (si package.json existe)
RUN composer install --no-dev --optimize-autoloader --no-interaction
RUN if [ -f package.json ]; then npm install && npm run build; fi

# Permissions et lien de stockage
RUN php artisan storage:link || true \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

# Démarrage : mise en cache de la configuration, migrations et lancement d'Apache
CMD php artisan config:cache && php artisan route:cache && php artisan view:cache && php artisan migrate --force && apache2-foreground
