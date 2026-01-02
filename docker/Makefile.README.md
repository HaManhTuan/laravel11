# Makefile Quick Reference

Makefile này cung cấp các lệnh tiện lợi để quản lý Laravel Docker setup.

## Xem tất cả lệnh có sẵn

```bash
make help
```

## Các lệnh thường dùng

### Setup ban đầu
```bash
make install          # Setup hoàn chỉnh: build, start, generate key, migrate
```

### Quản lý containers
```bash
make up               # Khởi động containers
make down             # Dừng containers
make restart          # Restart containers
make logs             # Xem logs
make shell            # Vào shell của app container
```

### Laravel commands
```bash
make artisan CMD="migrate"           # Chạy artisan command
make migrate                         # Chạy migrations
make seed                            # Chạy seeders
make migrate-fresh                   # Fresh migrations
make seed-fresh                      # Fresh + seed
```

### Cache
```bash
make clear                           # Clear tất cả cache
make cache                           # Cache config, route, view
make optimize                        # Optimize Laravel
```

### Composer
```bash
make composer-install                # Cài đặt dependencies
make composer-require PACKAGE="vendor/package"  # Cài đặt package
```

### Testing
```bash
make test                            # Chạy tests
make test-coverage                   # Tests với coverage
```

### Database
```bash
make mysql                           # Vào MySQL CLI
make db-backup FILE="backup.sql"     # Backup database
make db-restore FILE="backup.sql"    # Restore database
```

### Permissions
```bash
make permissions                     # Fix permissions cho storage và cache
```

### Thông tin
```bash
make info                            # Hiển thị thông tin containers và URLs
make ps                              # Xem trạng thái containers
```

## Ví dụ sử dụng

### Setup project lần đầu
```bash
make install
```

### Thêm package mới
```bash
make composer-require PACKAGE="laravel/sanctum"
make composer-dump
```

### Chạy migration mới
```bash
make migrate
```

### Xem logs khi có lỗi
```bash
make logs-app
```

### Vào container để debug
```bash
make shell
# Sau đó chạy các lệnh PHP/Laravel
php artisan tinker
```

### Clear cache khi có vấn đề
```bash
make clear
make restart-app
```

## Lưu ý

- Tất cả các lệnh artisan có thể được chạy qua: `make artisan CMD="command"`
- Tất cả các lệnh composer có thể được chạy qua: `make composer CMD="command"`
- Xem chi tiết tất cả lệnh: `make help`

