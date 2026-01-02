# Docker Setup cho Laravel Development

## Yêu cầu

- Docker >= 20.10
- Docker Compose >= 2.0

## Cấu trúc Files

- `Dockerfile`: Image chính cho Laravel application
- `docker/nginx.conf`: Cấu hình Nginx
- `docker/supervisord.conf`: Cấu hình Supervisor để quản lý processes
- `docker/start.sh`: Entrypoint script
- `docker compose.yml`: Cấu hình các services
- `.env.docker.example`: File mẫu cho biến môi trường

## Cách sử dụng

### 1. Setup ban đầu

```bash
# Copy file .env.example thành .env (nếu chưa có)
cp .env.example .env

# Cập nhật các biến môi trường trong .env từ .env.docker.example
# Đặc biệt chú ý:
# - DB_HOST=mysql
# - REDIS_HOST=redis
# - MAIL_HOST=mailhog

# Generate application key
docker compose run --rm app php artisan key:generate
```

### 2. Build và khởi động

```bash
# Build images
docker compose build

# Khởi động tất cả services
docker compose up -d

# Xem logs
docker compose logs -f app
```

### 3. Chạy migrations và seeders

```bash
# Chạy migrations
docker compose exec app php artisan migrate

# Chạy seeders (nếu có)
docker compose exec app php artisan db:seed
```

### 4. Các lệnh thường dùng

```bash
# Vào container
docker compose exec app sh

# Chạy artisan commands
docker compose exec app php artisan [command]

# Chạy composer
docker compose exec app composer [command]

# Xem logs
docker compose logs -f [service_name]

# Restart service
docker compose restart [service_name]

# Stop tất cả services
docker compose down

# Stop và xóa volumes (cẩn thận, sẽ mất data)
docker compose down -v
```

## Services

### App (Laravel)
- **Port**: 8898 (có thể thay đổi qua biến APP_PORT trong .env)
- **URL**: http://localhost:8898
- Chứa PHP-FPM, Nginx, và Supervisor

### MySQL
- **Port**: 3300 (có thể thay đổi qua biến DB_PORT trong .env)
- **Database**: laravel (mặc định)
- **Username**: laravel (mặc định)
- **Password**: laravel (mặc định)
- **Root Password**: root (mặc định)

### Redis
- **Port**: 6380 (có thể thay đổi qua biến REDIS_PORT trong .env)
- Dùng cho cache và queue

### Mailhog
- **Web UI**: http://localhost:8026 (có thể thay đổi qua biến MAILHOG_PORT trong .env)
- **SMTP Port**: 1026 (có thể thay đổi qua biến MAILHOG_SMTP_PORT trong .env)
- Dùng để test email trong development

## Volumes

- `mysql_data`: Lưu trữ MySQL data
- `redis_data`: Lưu trữ Redis data
- `laravel_storage`: Lưu trữ Laravel storage files
- `laravel_cache`: Lưu trữ Laravel cache files

## Development Tips

1. **Code Changes**: Code được mount trực tiếp, nên mọi thay đổi sẽ được reflect ngay (không cần rebuild)

2. **Cache**: Trong development, cache được clear tự động. Nếu cần clear thủ công:
   ```bash
   docker compose exec app php artisan cache:clear
   docker compose exec app php artisan config:clear
   docker compose exec app php artisan route:clear
   docker compose exec app php artisan view:clear
   ```

3. **Composer**: Khi thêm package mới, chạy trong container:
   ```bash
   docker compose exec app composer require [package]
   ```

4. **Database**: Kết nối từ host machine:
   - Host: localhost
   - Port: 3300
   - Database: laravel
   - Username: laravel
   - Password: laravel

5. **Email Testing**: Tất cả email sẽ được gửi đến Mailhog. Xem tại http://localhost:8026

## Troubleshooting

### Permission issues
```bash
# Fix permissions cho storage và cache
docker compose exec app chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache
docker compose exec app chmod -R 775 /var/www/storage /var/www/bootstrap/cache
```

### Rebuild container
```bash
# Rebuild từ đầu
docker compose build --no-cache app
docker compose up -d
```

### Clear everything
```bash
# Stop và xóa tất cả
docker compose down -v
docker compose build --no-cache
docker compose up -d
```

