#!/bin/bash
set -e

# Optimize Laravel for production
php artisan config:cache || true
php artisan route:cache || true
php artisan view:cache || true

# Start Apache
exec apache2-foreground

