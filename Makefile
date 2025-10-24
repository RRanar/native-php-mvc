# Simple Makefile for PHP MVC Auth project

.PHONY: up down rebuild logs test composer bash db migrate 

up:
	docker compose up -d --build

down:
	docker compose down

rebuild:
	docker compose down
	docker compose up -d --build

logs:
	docker compose logs -f app

bash:
	docker compose exec app bash

composer:
	docker compose exec app bash -c "curl -sS https://getcomposer.org/installer | php && php composer.phar install"

test:
	docker compose -f docker-compose.test.yml up --build --abort-on-container-exit
	docker compose -f docker-compose.test.yml down -v

db:
	docker compose exec db mysql -u root -proot test_task

migrate:
	docker compose exec app php cmd/migrate.php
