#!/bin/bash
# Ofelia's Angels - VPS Setup Script
# Run this on your VPS after git pull

set -e

echo "=== Ofelia's Angels Setup ==="

# 1. Create database and import
echo "[1/5] Creating database and importing data..."
mysql -u root -p -e "CREATE DATABASE IF NOT EXISTS ofelias_angels CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
mysql -u root -p ofelias_angels < database.sql
echo "  Database imported successfully."

# 2. Copy .env if not exists
echo "[2/5] Setting up .env..."
if [ ! -f @core/.env ]; then
    cp @core/.env.example @core/.env
    echo "  .env created from .env.example"
fi

# 3. Generate APP_KEY if empty
echo "[3/5] Checking APP_KEY..."
cd @core
if grep -q "APP_KEY=$" .env; then
    php artisan key:generate
    echo "  APP_KEY generated."
else
    echo "  APP_KEY already set."
fi

# 4. Fix permissions
echo "[4/5] Fixing permissions..."
chmod -R 775 storage/ 2>/dev/null || true
chmod -R 775 bootstrap/cache/ 2>/dev/null || true
chmod -R 775 assets/uploads/ 2>/dev/null || true

# 5. Clear cache
echo "[5/5] Clearing caches..."
php artisan cache:clear
php artisan config:clear
php artisan view:clear
php artisan route:clear

cd ..

echo ""
echo "=== Setup Complete ==="
echo "Site URL: https://ofelias.netivosolutions.top"
echo "Admin URL: https://ofelias.netivosolutions.top/login/admin"
echo ""
echo "Admin Login:"
echo "  Super Admin: super_admin / 12345678"
echo "  Admin: admin_user / password123"
