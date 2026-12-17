# WatchShop trên Render: PHP 8.4 + Apache.
# Project này đặt index.php ở thư mục gốc (kiểu shared hosting) và không
# dùng Vite khi chạy thật (CSS/JS lấy từ CDN) nên image rất gọn: chỉ cần
# PHP + Composer, không cần Node.
FROM php:8.4-apache

# Thư viện hệ thống + extension PHP mà Laravel cần.
RUN apt-get update && apt-get install -y --no-install-recommends \
        git unzip libsqlite3-dev libzip-dev libonig-dev \
    && docker-php-ext-install pdo_sqlite pdo_mysql mbstring bcmath zip exif opcache \
    && a2enmod rewrite \
    && rm -rf /var/lib/apt/lists/*

# Cho phép upload ảnh lớn hơn mặc định của PHP (ảnh sản phẩm, banner, CV).
RUN echo "upload_max_filesize=10M" > /usr/local/etc/php/conf.d/watchshop.ini \
    && echo "post_max_size=12M" >> /usr/local/etc/php/conf.d/watchshop.ini

# Apache phục vụ ngay thư mục gốc của project (nơi có index.php + .htaccess).
COPY docker/vhost.conf /etc/apache2/sites-available/000-default.conf

WORKDIR /var/www/html

# Cài dependency trước để tận dụng cache của Docker.
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist

COPY . .
RUN composer install --no-dev --optimize-autoloader \
    && mkdir -p storage/app/private storage/app/public \
        storage/framework/cache storage/framework/sessions storage/framework/views \
        storage/logs bootstrap/cache database \
    && touch database/database.sqlite \
    && chown -R www-data:www-data storage bootstrap/cache database \
    && chmod -R 775 storage bootstrap/cache

COPY docker/start.sh /usr/local/bin/start.sh
RUN chmod +x /usr/local/bin/start.sh

CMD ["start.sh"]
