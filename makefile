# Load variables from .env.local
include docker/.env.local
export $(shell sed -n 's/=.*//p' docker/.env.local)

# Variables
DOCKER_COMPOSE = docker compose -f docker/docker-compose.yml

#Docker
print-env:
	@cat docker/.env.local

init:
	$(MAKE) up
	$(MAKE) composer-install
	@echo "\033[1;32m[ OK ] Initialization has completed successfully!\033[0m"

up:
	$(DOCKER_COMPOSE) up -d

down:
	$(DOCKER_COMPOSE) down

restart:
	$(DOCKER_COMPOSE) restart

#PHP
bash:
	cd docker && docker exec -it $(PHP_CONTAINER_NAME) bash

composer-install:
	cd docker && docker exec -it $(PHP_CONTAINER_NAME) bash -c "composer install"

create-migration:
	cd docker && docker exec -it $(PHP_CONTAINER_NAME) bash -c "php bin/console make:migration"

migrate:
	cd docker && docker exec -it $(PHP_CONTAINER_NAME) bash -c "php bin/console doctrine:migrations:migrate"

bootstrap-fixtures:
	cd docker && docker exec -it $(PHP_CONTAINER_NAME) bash -c "php bin/console doctrine:fixtures:load --group=bootstrap --append"

reset-fixtures:
	cd docker && docker exec -it $(PHP_CONTAINER_NAME) bash -c "\
		php bin/console doctrine:database:drop --force && \
		php bin/console doctrine:database:create && \
		php bin/console doctrine:migrations:migrate && \
		php bin/console doctrine:fixtures:load --group=bootstrap \
	"


#PHP tools
phpstan:
	cd docker && docker exec -it $(PHP_CONTAINER_NAME) bash -c "vendor/bin/phpstan analyse src/"

phpcsfixer:
	cd docker && docker exec -it $(PHP_CONTAINER_NAME) bash -c "vendor/bin/php-cs-fixer fix src"

warnings-generate:
	cd docker && docker exec -it $(PHP_CONTAINER_NAME) bash -c "php bin/console app:warnings:generate"