#Parte da imagem oficial do PHP 8.3 com FPM (ideal para trabalhar com Nginx).
FROM php:8.4-fpm

#Instala dependências do sistema, extensões PHP para PostgreSQL e filas, e copia o Composer.
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpq-dev \
    libzip-dev \
    zip \
    unzip \
    && docker-php-ext-install pdo pdo_pgsql pcntl zip opcache \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

#Define o diretório de trabalho onde o código do Laravel será montado.
WORKDIR /var/www/html
