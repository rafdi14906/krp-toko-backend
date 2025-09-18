FROM php:8.2-cli

# Install dependencies
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libzip-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    libbrotli-dev \
    && docker-php-ext-install pdo pdo_mysql zip pcntl

RUN apt-get update && apt-get install -y \
    dnsutils \
    iputils-ping \
    telnet \
    && rm -rf /var/lib/apt/lists/*

# Install Swoole
RUN pecl install swoole && docker-php-ext-enable swoole

# Install Composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

WORKDIR /var/www

# Copy application
COPY . .

# Install dependencies
RUN composer install

EXPOSE 8000
CMD php artisan octane:start --server=${OCTANE_SERVER} --host=0.0.0.0 --port=8000