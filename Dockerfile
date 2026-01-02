# Sử dụng base image PHP 8.2 (Laravel 11.x yêu cầu PHP ^8.2)
FROM php:8.2-fpm-alpine3.17

# Metadata
LABEL maintainer="Tuan An"
LABEL description="Laravel 11.x production container with PHP-FPM, Nginx, and Supervisor"

# Cài đặt các dependencies cần thiết
RUN apk add --no-cache \
    nginx \
    supervisor \
    curl \
    git \
    unzip \
    oniguruma-dev \
    libzip-dev \
    mysql-client \
    freetype-dev \
    libjpeg-turbo-dev \
    libpng-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) \
    pdo \
    pdo_mysql \
    zip \
    opcache \
    gd \
    mbstring \
    && apk del --no-cache freetype-dev libjpeg-turbo-dev \
    && apk add --no-cache libpng libjpeg-turbo freetype

# Cài đặt Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Tạo thư mục làm việc
WORKDIR /var/www

# Copy composer files để tận dụng layer caching
COPY composer.json composer.lock* ./

# Cài đặt dependencies (bao gồm dev dependencies cho development)
# Sử dụng ARG để có thể chọn install dev dependencies hay không
ARG INSTALL_DEV=true
RUN if [ "$INSTALL_DEV" = "true" ] ; then \
        composer install --no-scripts --no-autoloader --prefer-dist ; \
    else \
        composer install --no-dev --no-scripts --no-autoloader --prefer-dist --optimize-autoloader ; \
    fi

# Copy toàn bộ source code
COPY . .

# Hoàn tất composer autoload và scripts
RUN if [ "$INSTALL_DEV" = "true" ] ; then \
        composer dump-autoload && composer run-script post-autoload-dump || true ; \
    else \
        composer dump-autoload --optimize --classmap-authoritative && composer run-script --no-dev post-autoload-dump || true ; \
    fi

# Copy các file cấu hình Docker
COPY docker/nginx.conf /etc/nginx/nginx.conf
COPY docker/supervisord.conf /etc/supervisor/conf.d/supervisord.conf
COPY docker/start.sh /usr/local/bin/start.sh

# Tạo thư mục cần thiết và set permissions
RUN mkdir -p /var/www/storage/framework/sessions \
    /var/www/storage/framework/views \
    /var/www/storage/framework/cache \
    /var/www/storage/logs \
    /var/www/bootstrap/cache \
    /var/run/nginx \
    /var/log/supervisor \
    && chown -R www-data:www-data /var/www/storage \
    /var/www/bootstrap/cache \
    && chmod -R 775 /var/www/storage \
    /var/www/bootstrap/cache \
    && chmod +x /usr/local/bin/start.sh

# Tạo log directory cho PHP-FPM và tạo file log với permissions đúng
RUN mkdir -p /usr/local/var/log \
    && touch /usr/local/var/log/php-fpm.log \
    && chown -R www-data:www-data /usr/local/var/log \
    && chmod -R 755 /usr/local/var/log \
    && chmod 666 /usr/local/var/log/php-fpm.log

# Cấu hình PHP-FPM - sửa error_log trong global config và thêm php_admin_value trong pool
RUN sed -i 's/listen = 127.0.0.1:9000/listen = \/var\/run\/php-fpm.sock/' /usr/local/etc/php-fpm.d/www.conf \
    && sed -i 's/;listen.owner = www-data/listen.owner = www-data/' /usr/local/etc/php-fpm.d/www.conf \
    && sed -i 's/;listen.group = www-data/listen.group = www-data/' /usr/local/etc/php-fpm.d/www.conf \
    && sed -i 's/;listen.mode = 0660/listen.mode = 0660/' /usr/local/etc/php-fpm.d/www.conf \
    && sed -i 's/user = www-data/user = www-data/' /usr/local/etc/php-fpm.d/www.conf \
    && sed -i 's/group = www-data/group = www-data/' /usr/local/etc/php-fpm.d/www.conf \
    && echo "" >> /usr/local/etc/php-fpm.d/www.conf \
    && echo "; Override error_log to use stderr" >> /usr/local/etc/php-fpm.d/www.conf \
    && echo "php_admin_value[error_log] = /proc/self/fd/2" >> /usr/local/etc/php-fpm.d/www.conf \
    && sed -i 's|^;error_log = log/php-fpm.log|error_log = /proc/self/fd/2|' /usr/local/etc/php-fpm.conf \
    && sed -i 's|^error_log = log/php-fpm.log|error_log = /proc/self/fd/2|' /usr/local/etc/php-fpm.conf || true

# Cấu hình OPcache (validate_timestamps=1 cho development để code changes được reflect)
RUN echo "opcache.enable=1" >> /usr/local/etc/php/conf.d/opcache.ini \
    && echo "opcache.memory_consumption=256" >> /usr/local/etc/php/conf.d/opcache.ini \
    && echo "opcache.interned_strings_buffer=16" >> /usr/local/etc/php/conf.d/opcache.ini \
    && echo "opcache.max_accelerated_files=20000" >> /usr/local/etc/php/conf.d/opcache.ini \
    && echo "opcache.validate_timestamps=1" >> /usr/local/etc/php/conf.d/opcache.ini \
    && echo "opcache.revalidate_freq=0" >> /usr/local/etc/php/conf.d/opcache.ini \
    && echo "opcache.save_comments=1" >> /usr/local/etc/php/conf.d/opcache.ini \
    && echo "opcache.fast_shutdown=1" >> /usr/local/etc/php/conf.d/opcache.ini

# Expose port 80
EXPOSE 80

# Sử dụng script start.sh làm entrypoint
ENTRYPOINT ["/usr/local/bin/start.sh"]

# Supervisor sẽ quản lý các processes
CMD ["/usr/bin/supervisord", "-c", "/etc/supervisor/conf.d/supervisord.conf"]

