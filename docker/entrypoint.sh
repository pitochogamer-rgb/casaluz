#!/bin/sh
set -e

cd /var/www/html

# No Render o URL público é injetado automaticamente
export APP_URL="${APP_URL:-$RENDER_EXTERNAL_URL}"

# Cria/atualiza as tabelas e garante o catálogo e as contas de demonstração
php artisan migrate --force
php artisan db:seed --force

# Configuração em cache com as variáveis reais do servidor
php artisan config:clear
php artisan config:cache

exec apache2-foreground
