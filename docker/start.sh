#!/bin/sh
set -e

# Script khởi động container
# Đảm bảo permissions cho storage và bootstrap/cache
echo "Đang kiểm tra và thiết lập permissions..."

# Tạo các thư mục nếu chưa tồn tại
mkdir -p /var/www/storage/framework/sessions
mkdir -p /var/www/storage/framework/views
mkdir -p /var/www/storage/framework/cache
mkdir -p /var/www/storage/logs
mkdir -p /var/www/bootstrap/cache
mkdir -p /var/run/nginx
mkdir -p /var/log/supervisor

# Set permissions cho storage và bootstrap/cache
chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache
chmod -R 775 /var/www/storage /var/www/bootstrap/cache

# Tạo socket directory cho PHP-FPM nếu chưa có
mkdir -p /var/run
chown www-data:www-data /var/run

# Tạo log directory cho PHP-FPM và set permissions
mkdir -p /usr/local/var/log
chown -R www-data:www-data /usr/local/var/log
chmod -R 777 /usr/local/var/log

# Tạo file log nếu chưa có và set permissions
touch /usr/local/var/log/php-fpm.log 2>/dev/null || true
chown www-data:www-data /usr/local/var/log/php-fpm.log 2>/dev/null || true
chmod 666 /usr/local/var/log/php-fpm.log 2>/dev/null || true

# Kiểm tra file .env
if [ ! -f /var/www/.env ]; then
    echo "Cảnh báo: File .env không tồn tại. Vui lòng tạo file .env trước khi chạy container."
fi

# Kiểm tra và cài đặt composer dependencies nếu chưa có
if [ ! -f /var/www/vendor/autoload.php ]; then
    echo "Vendor directory chưa có, đang cài đặt composer dependencies..."
    composer install --no-interaction --prefer-dist || true
fi

# Clear cache và optimize cho development (không cache trong development)
if [ -f /var/www/artisan ] && [ -f /var/www/vendor/autoload.php ]; then
    echo "Đang clear cache Laravel..."
    php /var/www/artisan config:clear 2>/dev/null || true
    php /var/www/artisan route:clear 2>/dev/null || true
    php /var/www/artisan view:clear 2>/dev/null || true
    php /var/www/artisan cache:clear 2>/dev/null || true

    # Chỉ optimize nếu là production
    if [ "${APP_ENV:-local}" = "production" ]; then
        echo "Đang tối ưu hóa Laravel cho production..."
        php /var/www/artisan config:cache || true
        php /var/www/artisan route:cache || true
        php /var/www/artisan view:cache || true
    fi
fi

echo "Khởi động Supervisor để quản lý PHP-FPM và Nginx..."
exec /usr/bin/supervisord -c /etc/supervisor/conf.d/supervisord.conf

