# Hướng dẫn Setup môi trường Development

## Yêu cầu hệ thống

- Docker Desktop
- Git
- Make (optional, nhưng khuyến nghị)

## Các bước setup

### 1. Clone repository

```bash
git clone <repository-url>
cd laravel11
```

### 2. Checkout branch development

```bash
git checkout dev
```

### 3. Copy file môi trường

```bash
cp .env.example .env
```

**Lưu ý quan trọng:** File `.env` đã được cấu hình đúng cho Docker. **KHÔNG** thay đổi các biến sau:

- `DB_HOST=mysql` (không phải localhost)
- `DB_PORT=3306` (port nội bộ Docker, không phải 3300)
- `REDIS_HOST=redis`
- `REDIS_PORT=6379`
- `MAIL_HOST=mailhog`

### 4. Khởi động Docker containers

**Sử dụng Make (khuyến nghị):**

```bash
make install
```

Lệnh này sẽ tự động:
- Build Docker images
- Khởi động containers
- Cài đặt Composer dependencies
- Generate application key
- Chạy migrations

**Hoặc sử dụng Docker Compose trực tiếp:**

```bash
docker compose build
docker compose up -d
docker compose exec app composer install
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate
docker compose exec app php artisan db:seed
```

### 5. Truy cập ứng dụng

- **Web Application:** http://localhost:8898
- **Mailhog (Email testing):** http://localhost:8026

### 6. Kết nối Database từ máy local

Nếu cần kết nối MySQL từ máy local (TablePlus, MySQL Workbench, v.v.):

- **Host:** localhost
- **Port:** 3300 (không phải 3306)
- **Database:** laravel
- **Username:** laravel
- **Password:** laravel

## Các lệnh Make hữu ích

```bash
# Xem tất cả lệnh có sẵn
make help

# Khởi động containers
make up

# Dừng containers
make down

# Restart containers
make restart

# Xem logs
make logs
make logs-app
make logs-mysql

# Chạy migrations
make migrate

# Chạy seeders
make seed

# Truy cập shell của app container
make shell

# Clear cache
make clear
```

## Cấu trúc Ports

### Ports cho Container Network (nội bộ Docker):
- **MySQL:** 3306
- **Redis:** 6379
- **Mailhog SMTP:** 1025

### Ports cho Host Machine (truy cập từ máy local):
- **Web Application:** 8898
- **MySQL:** 3300
- **Redis:** 6380
- **Mailhog Web UI:** 8026
- **Mailhog SMTP:** 1026

## Troubleshooting

### Lỗi "Connection refused" khi truy cập web

1. Kiểm tra file `.env` có đúng cấu hình:
   ```
   DB_HOST=mysql
   DB_PORT=3306
   ```

2. Restart app container:
   ```bash
   make restart-app
   # hoặc
   docker compose restart app
   ```

3. Clear Laravel cache:
   ```bash
   docker compose exec app php artisan config:clear
   docker compose exec app php artisan cache:clear
   ```

### Container không khởi động được

1. Xóa containers và volumes cũ:
   ```bash
   make down-volumes
   ```

2. Rebuild và khởi động lại:
   ```bash
   make build
   make up
   make migrate
   make seed
   ```

### Port đã được sử dụng

Nếu port 8898, 3300, hoặc 6380 đã được sử dụng, có thể thay đổi trong file `.env`:

```env
APP_PORT=8899
DB_PORT_HOST=3301
REDIS_PORT_HOST=6381
```

Sau đó restart containers:
```bash
make restart
```

## Git Workflow

### Tạo branch mới cho feature

```bash
git checkout dev
git pull origin dev
git checkout -b feature/ten-feature
```

### Commit và push

```bash
git add .
git commit -m "Your message"
git push origin feature/ten-feature
```

### Merge vào dev

Tạo Pull Request trên GitHub/GitLab để merge vào branch `dev`.

## API Documentation

- Xem file `API_ENDPOINTS.md` để biết chi tiết về các API endpoints
- Xem file `API_AUTH.md` để biết cách authentication

## Lưu ý quan trọng

1. **Không commit file `.env`** vào git
2. **Luôn pull branch `dev` mới nhất** trước khi tạo branch mới
3. **Chạy migrations và seeders** sau khi pull code mới
4. **Clear cache** sau khi thay đổi config
5. **Sử dụng port mapping đúng**: 3306 trong Docker, 3300 từ host machine

## Support

Nếu gặp vấn đề, hãy:
1. Kiểm tra logs: `make logs-app`
2. Kiểm tra container status: `docker compose ps`
3. Liên hệ team lead hoặc tạo issue trên repository
