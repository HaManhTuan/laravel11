# Cấu hình Environment Variables cho Docker

## Các biến môi trường cần thiết trong file .env

Copy các giá trị sau vào file `.env` của bạn:

```env
APP_NAME=Laravel
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_TIMEZONE=UTC
APP_URL=http://localhost:8898

# Database Configuration
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=laravel
DB_PASSWORD=laravel

# Redis Configuration
REDIS_CLIENT=phpredis
REDIS_HOST=redis
REDIS_PASSWORD=null
REDIS_PORT=6379

# Mail Configuration (Mailhog cho development)
MAIL_MAILER=smtp
MAIL_HOST=mailhog
MAIL_PORT=1026

# Docker Compose Ports
APP_PORT=8898
DB_PORT=3300
REDIS_PORT=6380
MAILHOG_PORT=8026
MAILHOG_SMTP_PORT=1026
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="${APP_NAME}"
```

## Lưu ý quan trọng

1. **DB_HOST**: Phải là `mysql` (tên service trong docker-compose)
2. **REDIS_HOST**: Phải là `redis` (tên service trong docker-compose)
3. **MAIL_HOST**: Phải là `mailhog` (tên service trong docker-compose)
4. **APP_KEY**: Chạy `make key-generate` hoặc `docker-compose run --rm app php artisan key:generate` để generate

## Ports Configuration

Các port đã được cấu hình như sau:
- **Laravel App**: Port 8898 (thay vì 8000)
- **MySQL**: Port 3300 (thay vì 3306)
- **Redis**: Port 6380 (thay vì 6379)
- **Mailhog UI**: Port 8026 (thay vì 8025)
- **Mailhog SMTP**: Port 1026 (thay vì 1025)

Lưu ý: Các port bên trong container vẫn giữ nguyên (80, 3306, 6379, 8025, 1025), chỉ có port mapping ra host machine được thay đổi.

