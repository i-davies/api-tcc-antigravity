#!/bin/bash

# Substitui a porta no arquivo de configuração do Nginx
PORT=${PORT:-80}
sed -i "s/%PORT%/${PORT}/g" /etc/nginx/sites-available/default

# Otimizações do Laravel
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Inicia o PHP-FPM em background
php-fpm -D

# Inicia o Nginx em foreground
nginx -g "daemon off;"
