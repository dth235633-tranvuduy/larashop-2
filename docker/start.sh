#!/usr/bin/env bash
# Khởi động WatchShop trên Render:
# 1. Apache lắng nghe đúng cổng Render cấp qua biến $PORT (mặc định 10000).
# 2. Tạo file SQLite nếu chưa có, chạy migration cho khớp code mới nhất.
# 3. Nạp dữ liệu thiết yếu (trạng thái đơn hàng + tài khoản admin nếu khai).
# 4. Chạy Apache ở foreground.
set -e

PORT="${PORT:-10000}"
sed -i "s/^Listen 80$/Listen ${PORT}/" /etc/apache2/ports.conf

cd /var/www/html

if [ "${DB_CONNECTION:-sqlite}" = "sqlite" ]; then
    touch database/database.sqlite
    chown www-data:www-data database/database.sqlite || true
fi

php artisan config:clear
php artisan migrate --force
php artisan storage:link || true
php docker/seed-essentials.php

exec apache2-foreground
