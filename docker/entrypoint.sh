#!/bin/sh
set -e

cd /var/www/html

# No Render o URL público é injetado automaticamente
export APP_URL="${APP_URL:-$RENDER_EXTERNAL_URL}"

# A plataforma injeta a porta a usar; por omissão, 10000 (Render)
PORT="${PORT:-10000}"
sed -ri "s/^Listen [0-9]+$/Listen ${PORT}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf
echo "ServerName localhost" >> /etc/apache2/apache2.conf

# Normaliza a APP_KEY para o formato do Laravel (base64 de 32 bytes), mantendo-a estável
if [ -n "$APP_KEY" ] && [ "${APP_KEY#base64:}" = "$APP_KEY" ]; then
  export APP_KEY="base64:$(php -r 'echo base64_encode(hash("sha256", getenv("APP_KEY"), true));')"
fi

# Cria/atualiza as tabelas e garante o catálogo e as contas de demonstração
php artisan migrate --force
php artisan db:seed --force

# Configuração em cache com as variáveis reais do servidor
php artisan config:clear
php artisan config:cache

# Garante que o servidor web consegue escrever nos diretórios de runtime
chown -R www-data:www-data storage bootstrap/cache

exec apache2-foreground
