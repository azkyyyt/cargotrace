#!/bin/sh
set -e

echo "==> Initializing CargoTrace Production..."

# Enable multi-worker PHP server for responsive concurrent requests on Render / Cloud
export PHP_CLI_SERVER_WORKERS="${PHP_CLI_SERVER_WORKERS:-4}"

# Auto-generate or ensure default APP_KEY
if [ -z "$APP_KEY" ]; then
    export APP_KEY="base64:gBPHtJFSMWM9mmRllA19v8R3shySpdezmJxdN/YOMc8="
fi

# Unified Database Auto-Detection: Supabase (PostgreSQL), MySQL (Railway/Cloud), or SQLite Fallback
RAW_DB_URL="${SUPABASE_DB_URL:-${DATABASE_URL:-${DB_URL:-$POSTGRES_URL}}}"

if [ -n "$RAW_DB_URL" ]; then
    case "$RAW_DB_URL" in
        postgres://*|postgresql://*)
            # Automatically switch Supabase Transaction Pooler (:6543) to Session Pooler (:5432)
            # so IPv4 works on Render AND native Laravel prepared statements/migrations succeed.
            CLEAN_PG_URL=$(echo "$RAW_DB_URL" | sed 's/\.pooler\.supabase\.com:6543/.pooler.supabase.com:5432/g')
            export DB_CONNECTION="pgsql"
            export DB_URL="$CLEAN_PG_URL"
            export DATABASE_URL="$CLEAN_PG_URL"
            export DB_SSLMODE="${DB_SSLMODE:-require}"
            echo "==> Connected to PostgreSQL / Supabase via DATABASE_URL."
            ;;
        mysql://*)
            export DB_CONNECTION="mysql"
            export DB_URL="$RAW_DB_URL"
            echo "==> Connected to MySQL via DATABASE_URL."
            ;;
    esac
elif [ -n "$MYSQLHOST" ]; then
    export DB_HOST="$MYSQLHOST"
    export DB_PORT="${MYSQLPORT:-3306}"
    export DB_DATABASE="${MYSQLDATABASE:-railway}"
    export DB_USERNAME="${MYSQLUSER:-root}"
    export DB_PASSWORD="$MYSQLPASSWORD"
    export DB_CONNECTION="mysql"
    echo "==> Connected to Railway MySQL ($DB_HOST)."
elif [ -n "$MYSQL_URL" ]; then
    export DB_URL="$MYSQL_URL"
    export DB_CONNECTION="mysql"
    echo "==> Connected to MySQL via MYSQL_URL."
fi

# If neither PostgreSQL nor MySQL is configured, safely fallback to SQLite
if [ "$DB_CONNECTION" != "mysql" ] && [ "$DB_CONNECTION" != "pgsql" ] && { [ -z "$DB_HOST" ] || [ "$DB_HOST" = "127.0.0.1" ]; }; then
    if [ -d "/data" ]; then
        echo "==> Using persistent SQLite database at /data/database.sqlite..."
        touch /data/database.sqlite
        export DB_CONNECTION=sqlite
        export DB_DATABASE=/data/database.sqlite
    else
        echo "==> Setting up SQLite fallback (set DATABASE_URL to Supabase URI for permanent cloud storage)..."
        mkdir -p database
        touch database/database.sqlite
        export DB_CONNECTION=sqlite
        export DB_DATABASE=/var/www/html/database/database.sqlite
    fi
fi

# Clear old configuration cache (do NOT cache config so runtime env vars take effect immediately)
php artisan config:clear || true
php artisan route:clear || true
php artisan view:clear || true

# Run database migrations and seeders automatically
echo "==> Running database migrations..."
php artisan migrate --force 2>&1 || echo "WARNING: migrate had errors above"
echo "==> Running database seeders..."
php artisan db:seed --force 2>&1 || echo "WARNING: seed had errors above"

# Cache routes and views
php artisan route:cache || true
php artisan view:cache || true

PORT_TO_USE="${PORT:-8000}"
echo "==> CargoTrace is live on port $PORT_TO_USE (DB_CONNECTION=$DB_CONNECTION)"
exec php artisan serve --host=0.0.0.0 --port="$PORT_TO_USE"
