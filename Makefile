.PHONY: help install build up down restart logs shell artisan composer migrate seed test clear clean

# Biến mặc định
COMPOSE = docker compose
EXEC = $(COMPOSE) exec app
RUN = $(COMPOSE) run --rm app
PHP = $(EXEC) php
COMPOSER = $(EXEC) composer

# Màu sắc cho output
GREEN  := $(shell tput -Txterm setaf 2)
YELLOW := $(shell tput -Txterm setaf 3)
WHITE  := $(shell tput -Txterm setaf 7)
RESET  := $(shell tput -Txterm sgr0)

##@ General

help: ## Hiển thị danh sách các lệnh có sẵn
	@echo '${YELLOW}Laravel Docker Makefile Commands:${RESET}'
	@echo ''
	@awk 'BEGIN {FS = ":.*##"; printf "\n${WHITE}Usage:${RESET}\n  make ${GREEN}<target>${RESET}\n"} /^[a-zA-Z_-]+:.*?##/ { printf "  ${GREEN}%-20s${RESET} %s\n", $$1, $$2 } /^##@/ { printf "\n${WHITE}%s${RESET}\n", substr($$0, 5) } ' $(MAKEFILE_LIST)

##@ Setup

install: ## Setup ban đầu: build, start, generate key, migrate
	@echo '${YELLOW}Đang setup Laravel project...${RESET}'
	@$(MAKE) build
	@$(MAKE) up
	@echo '${YELLOW}Đang chờ services khởi động...${RESET}'
	@sleep 5
	@echo '${YELLOW}Đang cài đặt composer dependencies...${RESET}'
	@$(COMPOSER) install --no-interaction --prefer-dist
	@$(MAKE) key-generate
	@$(MAKE) migrate
	@echo '${GREEN}Setup hoàn tất! Truy cập: http://localhost:8898${RESET}'

build: ## Build Docker images
	@echo '${YELLOW}Đang build Docker images...${RESET}'
	@$(COMPOSE) build

build-no-cache: ## Build Docker images không sử dụng cache
	@echo '${YELLOW}Đang build Docker images (no cache)...${RESET}'
	@$(COMPOSE) build --no-cache

##@ Container Management

up: ## Khởi động tất cả containers
	@echo '${YELLOW}Đang khởi động containers...${RESET}'
	@$(COMPOSE) up -d
	@echo '${GREEN}Containers đã khởi động!${RESET}'

down: ## Dừng và xóa containers
	@echo '${YELLOW}Đang dừng containers...${RESET}'
	@$(COMPOSE) down

down-volumes: ## Dừng và xóa containers cùng với volumes (cẩn thận: sẽ mất data)
	@echo '${YELLOW}Đang dừng containers và xóa volumes...${RESET}'
	@$(COMPOSE) down -v

restart: ## Restart tất cả containers
	@echo '${YELLOW}Đang restart containers...${RESET}'
	@$(COMPOSE) restart

restart-app: ## Restart chỉ app container
	@echo '${YELLOW}Đang restart app container...${RESET}'
	@$(COMPOSE) restart app

stop: ## Dừng containers (không xóa)
	@echo '${YELLOW}Đang dừng containers...${RESET}'
	@$(COMPOSE) stop

start: ## Khởi động containers đã tồn tại
	@echo '${YELLOW}Đang khởi động containers...${RESET}'
	@$(COMPOSE) start

##@ Logs

logs: ## Xem logs của tất cả services
	@$(COMPOSE) logs -f

logs-app: ## Xem logs của app service
	@$(COMPOSE) logs -f app

logs-mysql: ## Xem logs của MySQL service
	@$(COMPOSE) logs -f mysql

logs-redis: ## Xem logs của Redis service
	@$(COMPOSE) logs -f redis

logs-mailhog: ## Xem logs của Mailhog service
	@$(COMPOSE) logs -f mailhog

##@ Access

shell: ## Vào shell của app container
	@$(EXEC) sh

bash: ## Vào bash của app container (nếu có)
	@$(EXEC) bash

root: ## Vào shell với quyền root
	@$(COMPOSE) exec -u root app sh

mysql: ## Vào MySQL CLI
	@$(COMPOSE) exec mysql mysql -u laravel -plaravel laravel

redis-cli: ## Vào Redis CLI
	@$(COMPOSE) exec redis redis-cli

##@ Laravel Commands

artisan: ## Chạy artisan command (usage: make artisan CMD="migrate")
	@$(PHP) artisan $(CMD)

key-generate: ## Generate application key
	@echo '${YELLOW}Đang generate application key...${RESET}'
	@$(PHP) artisan key:generate

migrate: ## Chạy migrations
	@echo '${YELLOW}Đang chạy migrations...${RESET}'
	@$(PHP) artisan migrate

migrate-fresh: ## Chạy migrate:fresh (xóa và tạo lại database)
	@echo '${YELLOW}Đang chạy migrate:fresh...${RESET}'
	@$(PHP) artisan migrate:fresh

migrate-rollback: ## Rollback migrations
	@echo '${YELLOW}Đang rollback migrations...${RESET}'
	@$(PHP) artisan migrate:rollback

migrate-status: ## Xem trạng thái migrations
	@$(PHP) artisan migrate:status

seed: ## Chạy database seeders
	@echo '${YELLOW}Đang chạy seeders...${RESET}'
	@$(PHP) artisan db:seed

seed-fresh: ## Chạy migrate:fresh và seed
	@echo '${YELLOW}Đang chạy migrate:fresh và seed...${RESET}'
	@$(PHP) artisan migrate:fresh --seed

##@ Cache & Optimization

clear: ## Clear tất cả cache
	@echo '${YELLOW}Đang clear cache...${RESET}'
	@$(PHP) artisan cache:clear
	@$(PHP) artisan config:clear
	@$(PHP) artisan route:clear
	@$(PHP) artisan view:clear
	@echo '${GREEN}Cache đã được clear!${RESET}'

cache: ## Cache config, route, view (cho production)
	@echo '${YELLOW}Đang cache config, route, view...${RESET}'
	@$(PHP) artisan config:cache
	@$(PHP) artisan route:cache
	@$(PHP) artisan view:cache
	@echo '${GREEN}Cache đã được tạo!${RESET}'

optimize: ## Optimize Laravel (cache + autoload)
	@echo '${YELLOW}Đang optimize Laravel...${RESET}'
	@$(PHP) artisan optimize
	@$(PHP) artisan config:cache
	@$(PHP) artisan route:cache
	@$(PHP) artisan view:cache
	@echo '${GREEN}Optimize hoàn tất!${RESET}'

##@ Composer

composer: ## Chạy composer command (usage: make composer CMD="require package")
	@$(COMPOSER) $(CMD)

composer-install: ## Cài đặt composer dependencies
	@echo '${YELLOW}Đang cài đặt composer dependencies...${RESET}'
	@$(COMPOSER) install

composer-update: ## Cập nhật composer dependencies
	@echo '${YELLOW}Đang cập nhật composer dependencies...${RESET}'
	@$(COMPOSER) update

composer-dump: ## Dump autoload
	@echo '${YELLOW}Đang dump autoload...${RESET}'
	@$(COMPOSER) dump-autoload

composer-require: ## Install package (usage: make composer-require PACKAGE="vendor/package")
	@echo '${YELLOW}Đang cài đặt package: $(PACKAGE)...${RESET}'
	@$(COMPOSER) require $(PACKAGE)

##@ Testing

test: ## Chạy PHPUnit tests
	@echo '${YELLOW}Đang chạy tests...${RESET}'
	@$(PHP) artisan test

test-coverage: ## Chạy tests với coverage
	@echo '${YELLOW}Đang chạy tests với coverage...${RESET}'
	@$(PHP) artisan test --coverage

test-filter: ## Chạy tests với filter (usage: make test-filter FILTER="TestName")
	@$(PHP) artisan test --filter $(FILTER)

##@ Permissions

permissions: ## Fix permissions cho storage và cache
	@echo '${YELLOW}Đang fix permissions...${RESET}'
	@$(COMPOSE) exec -u root app chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache
	@$(COMPOSE) exec -u root app chmod -R 775 /var/www/storage /var/www/bootstrap/cache
	@echo '${GREEN}Permissions đã được fix!${RESET}'

##@ Database

db-backup: ## Backup database (usage: make db-backup FILE="backup.sql")
	@echo '${YELLOW}Đang backup database...${RESET}'
	@$(COMPOSE) exec mysql mysqldump -u laravel -plaravel laravel > $(FILE)
	@echo '${GREEN}Backup hoàn tất: $(FILE)${RESET}'

db-restore: ## Restore database (usage: make db-restore FILE="backup.sql")
	@echo '${YELLOW}Đang restore database...${RESET}'
	@$(COMPOSE) exec -T mysql mysql -u laravel -plaravel laravel < $(FILE)
	@echo '${GREEN}Restore hoàn tất!${RESET}'

##@ Maintenance

clean: ## Clean tất cả: stop, remove containers, volumes, và images
	@echo '${YELLOW}Đang clean tất cả...${RESET}'
	@$(COMPOSE) down -v --rmi local
	@echo '${GREEN}Clean hoàn tất!${RESET}'

ps: ## Xem trạng thái containers
	@$(COMPOSE) ps

top: ## Xem resource usage của containers
	@$(COMPOSE) top

stats: ## Xem stats của containers
	@docker stats $(shell docker-compose ps -q)

##@ Development Helpers

tinker: ## Mở Laravel Tinker
	@$(PHP) artisan tinker

queue-work: ## Chạy queue worker
	@echo '${YELLOW}Đang chạy queue worker...${RESET}'
	@$(PHP) artisan queue:work

queue-listen: ## Chạy queue listener
	@echo '${YELLOW}Đang chạy queue listener...${RESET}'
	@$(PHP) artisan queue:listen

schedule: ## Chạy scheduled tasks
	@$(PHP) artisan schedule:run

##@ Info

info: ## Hiển thị thông tin về containers và services
	@echo '${YELLOW}=== Container Status ===${RESET}'
	@$(COMPOSE) ps
	@echo ''
	@echo '${YELLOW}=== Services URLs ===${RESET}'
	@echo '${GREEN}Laravel App:${RESET} http://localhost:8898'
	@echo '${GREEN}Mailhog UI:${RESET} http://localhost:8026'
	@echo '${GREEN}MySQL:${RESET} localhost:3300'
	@echo '${GREEN}Redis:${RESET} localhost:6380'

