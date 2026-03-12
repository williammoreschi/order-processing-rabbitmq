#!/bin/sh
set -e

echo "Installing PHP dependencies..."

if [ ! -d "vendor" ]; then
  composer install --no-interaction --prefer-dist --optimize-autoloader
fi

echo "Waiting for MySQL..."

until php -r "
try {
    new PDO('mysql:host=mysql;dbname=orders_db', 'root', 'root');
    echo 'MySQL ready';
} catch (Exception \$e) {
    exit(1);
}
"; do
    echo "MySQL not ready yet..."
    sleep 2
done

echo "Running migrations..."
php spark migrate --all || true

echo "Starting Apache..."
apache2-foreground