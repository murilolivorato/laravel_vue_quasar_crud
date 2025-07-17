#!/bin/sh

# Create .env file from environment variables
cat > /var/www/html/.env << EOF
APP_NAME=Laravel
APP_ENV=\${APP_ENV:-production}
APP_KEY=\${APP_KEY}
APP_DEBUG=\${APP_DEBUG:-false}
APP_URL=\${APP_URL:-http://localhost}

LOG_CHANNEL=stack
LOG_DEPRECATIONS_CHANNEL=null
LOG_LEVEL=debug

DB_CONNECTION=\${DB_CONNECTION:-pgsql}
DB_HOST=\${DB_HOST:-postgres}
DB_PORT=\${DB_PORT:-5432}
DB_DATABASE=\${DB_DATABASE:-laravel_gke_db}
DB_USERNAME=\${DB_USERNAME:-test_user}
DB_PASSWORD=\${DB_PASSWORD}

BROADCAST_DRIVER=log
CACHE_DRIVER=\${CACHE_DRIVER:-redis}
FILESYSTEM_DISK=local
QUEUE_CONNECTION=\${QUEUE_CONNECTION:-redis}
SESSION_DRIVER=\${SESSION_DRIVER:-redis}
SESSION_LIFETIME=120

REDIS_HOST=\${REDIS_HOST:-redis-service}
REDIS_PASSWORD=null
REDIS_PORT=\${REDIS_PORT:-6379}

MAIL_MAILER=smtp
MAIL_HOST=mailpit
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="\${APP_NAME}"

AWS_ACCESS_KEY_ID=
AWS_SECRET_ACCESS_KEY=
AWS_DEFAULT_REGION=us-east-1
AWS_BUCKET=
AWS_USE_PATH_STYLE_ENDPOINT=false

PUSHER_APP_ID=
PUSHER_APP_KEY=
PUSHER_APP_SECRET=
PUSHER_HOST=
PUSHER_PORT=443
PUSHER_SCHEME=https
PUSHER_APP_CLUSTER=mt1

VITE_APP_NAME="\${APP_NAME}"
VITE_PUSHER_APP_KEY="\${PUSHER_APP_KEY}"
VITE_PUSHER_HOST="\${PUSHER_HOST}"
VITE_PUSHER_PORT="\${PUSHER_PORT}"
VITE_PUSHER_SCHEME="\${PUSHER_SCHEME}"
VITE_PUSHER_APP_CLUSTER="\${PUSHER_APP_CLUSTER}"
EOF

# Generate app key if not set
if [ -z "\$APP_KEY" ]; then
    php artisan key:generate --no-interaction
fi

# Run migrations
php artisan migrate --force

# Start supervisord
exec /usr/bin/supervisord -c /etc/supervisor/conf.d/supervisord.conf 