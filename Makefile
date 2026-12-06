DC = docker compose
WP = $(DC) exec -u www-data wordpress wp

.PHONY: instalar up down logs wp seed resetar shell

.env:
	cp .env.example .env
	sed -i "s/^HOST_UID=.*/HOST_UID=$$(id -u)/; s/^HOST_GID=.*/HOST_GID=$$(id -g)/" .env

instalar:
	bash ./instalar.sh

up:
	$(DC) up -d

down:
	$(DC) down

logs:
	$(DC) logs -f --tail=100

wp:
	$(WP) $(filter-out $@,$(MAKECMDGOALS))

seed:
	$(WP) eval-file /scripts/seed.php

resetar:
	$(DC) down -v
	find wordpress -mindepth 1 -maxdepth 1 ! -name wp-content -exec rm -rf {} +
	find wordpress/wp-content -mindepth 1 -maxdepth 1 ! -name themes ! -name plugins -exec rm -rf {} +
	find wordpress/wp-content/themes -mindepth 1 -maxdepth 1 ! -name docerrado-base -exec rm -rf {} +
	find wordpress/wp-content/plugins -mindepth 1 -maxdepth 1 ! -name 'docerrado-*' -exec rm -rf {} +

shell:
	$(DC) exec -u www-data wordpress bash

%:
	@:
