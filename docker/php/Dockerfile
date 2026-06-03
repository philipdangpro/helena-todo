# PHP 8.2 → recommandé pour Symfony 6.4
FROM php:8.2-fpm

# Installation des dépendances système nécessaires
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libpq-dev \
    libzip-dev \
    zip \
    && docker-php-ext-install pdo pdo_pgsql zip

# Copie Composer depuis l'image officielle
# → évite installation custom
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Dossier de travail du projet
WORKDIR /var/www/helena-todo