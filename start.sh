#!/bin/bash
# Jalankan migrasi database otomatis saat deploy
php artisan migrate --force

# Jalankan server Apache
apache2-foreground