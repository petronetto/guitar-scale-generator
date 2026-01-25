.PHONY: help build up down start stop restart ps logs shell composer console test lint fix phpstan rector clean

# Colors for terminal output
BLUE := \033[0;34m
GREEN := \033[0;32m
YELLOW := \033[0;33m
RED := \033[0;31m
NC := \033[0m # No Color

# Docker compose command
DOCKER_COMPOSE := docker-compose
DOCKER_EXEC := $(DOCKER_COMPOSE) exec php
CONSOLE := $(DOCKER_EXEC) php bin/console

##@ General

help: ## Display this help message
	@awk 'BEGIN {FS = ":.*##"; printf "\nUsage:\n  make $(BLUE)<target>$(NC)\n"} /^[a-zA-Z_-]+:.*?##/ { printf "  $(BLUE)%-20s$(NC) %s\n", $$1, $$2 } /^##@/ { printf "\n$(YELLOW)%s$(NC)\n", substr($$0, 5) } ' $(MAKEFILE_LIST)

##@ Docker Container Management

build: ## Build Docker containers
	@echo "$(GREEN)Building Docker containers...$(NC)"
	$(DOCKER_COMPOSE) build --no-cache

up: ## Start Docker containers in detached mode
	@echo "$(GREEN)Starting Docker containers...$(NC)"
	$(DOCKER_COMPOSE) up -d

down: ## Stop and remove Docker containers
	@echo "$(YELLOW)Stopping Docker containers...$(NC)"
	$(DOCKER_COMPOSE) down

start: ## Start existing Docker containers
	@echo "$(GREEN)Starting Docker containers...$(NC)"
	$(DOCKER_COMPOSE) start

stop: ## Stop Docker containers without removing them
	@echo "$(YELLOW)Stopping Docker containers...$(NC)"
	$(DOCKER_COMPOSE) stop

restart: ## Restart Docker containers
	@echo "$(YELLOW)Restarting Docker containers...$(NC)"
	$(DOCKER_COMPOSE) restart

ps: ## List running Docker containers
	@$(DOCKER_COMPOSE) ps

logs: ## Show Docker container logs (use: make logs SERVICE=php)
	@$(DOCKER_COMPOSE) logs -f $(SERVICE)

shell: ## Access PHP container shell
	@echo "$(BLUE)Accessing PHP container...$(NC)"
	@$(DOCKER_EXEC) /bin/bash

##@ Composer

composer-install: ## Install Composer dependencies
	@echo "$(GREEN)Installing Composer dependencies...$(NC)"
	$(DOCKER_EXEC) composer install

composer-update: ## Update Composer dependencies
	@echo "$(GREEN)Updating Composer dependencies...$(NC)"
	$(DOCKER_EXEC) composer update

composer-require: ## Install a Composer package (use: make composer-require PACKAGE=vendor/package)
	@echo "$(GREEN)Installing $(PACKAGE)...$(NC)"
	$(DOCKER_EXEC) composer require $(PACKAGE)

composer-require-dev: ## Install a Composer dev package (use: make composer-require-dev PACKAGE=vendor/package)
	@echo "$(GREEN)Installing $(PACKAGE) as dev dependency...$(NC)"
	$(DOCKER_EXEC) composer require --dev $(PACKAGE)

composer-remove: ## Remove a Composer package (use: make composer-remove PACKAGE=vendor/package)
	@echo "$(RED)Removing $(PACKAGE)...$(NC)"
	$(DOCKER_EXEC) composer remove $(PACKAGE)

composer-dump: ## Dump Composer autoloader
	@echo "$(GREEN)Dumping Composer autoloader...$(NC)"
	$(DOCKER_EXEC) composer dump-autoload

composer: ## Run arbitrary Composer command (use: make composer CMD="show --tree")
	@$(DOCKER_EXEC) composer $(CMD)

##@ Symfony Console

console: ## Run Symfony console command (use: make console CMD="cache:clear")
	@$(CONSOLE) $(CMD)

cc: ## Clear cache
	@echo "$(GREEN)Clearing cache...$(NC)"
	@$(CONSOLE) cache:clear

cache-warmup: ## Warm up cache
	@echo "$(GREEN)Warming up cache...$(NC)"
	@$(CONSOLE) cache:warmup

debug-router: ## Debug router
	@$(CONSOLE) debug:router

debug-container: ## Debug container
	@$(CONSOLE) debug:container

##@ Testing & Quality

test: ## Run PHPUnit tests
	@echo "$(GREEN)Running tests...$(NC)"
	$(DOCKER_EXEC) ./vendor/bin/phpunit

test-coverage: ## Run PHPUnit tests with coverage
	@echo "$(GREEN)Running tests with coverage...$(NC)"
	$(DOCKER_EXEC) XDEBUG_MODE=coverage ./vendor/bin/phpunit --coverage-html var/coverage

phpstan: ## Run PHPStan static analysis
	@echo "$(GREEN)Running PHPStan...$(NC)"
	$(DOCKER_EXEC) ./vendor/bin/phpstan analyse

rector: ## Run Rector (dry-run)
	@echo "$(GREEN)Running Rector (dry-run)...$(NC)"
	$(DOCKER_EXEC) ./vendor/bin/rector process --dry-run

rector-fix: ## Run Rector and apply changes
	@echo "$(GREEN)Running Rector and applying changes...$(NC)"
	$(DOCKER_EXEC) ./vendor/bin/rector process

fix: ## Run PHP CS Fixer
	@echo "$(GREEN)Running PHP CS Fixer...$(NC)"
	$(DOCKER_EXEC) ./vendor/bin/php-cs-fixer fix

lint: ## Run all linters (PHPStan, PHP CS Fixer dry-run)
	@echo "$(GREEN)Running linters...$(NC)"
	@$(MAKE) phpstan
	@$(DOCKER_EXEC) ./vendor/bin/php-cs-fixer fix --dry-run --diff

qa: ## Run all quality assurance checks (lint + test)
	@echo "$(GREEN)Running quality assurance checks...$(NC)"
	@$(MAKE) lint
	@$(MAKE) test

##@ Cleanup

clean: ## Remove cache, logs, and temporary files
	@echo "$(RED)Cleaning up...$(NC)"
	rm -rf var/cache/* var/log/* var/sessions/*
	@echo "$(GREEN)Cleanup complete!$(NC)"

clean-all: clean down ## Full cleanup: remove cache, logs, and stop containers
	@echo "$(GREEN)Full cleanup complete!$(NC)"

##@ Project Setup

setup: build up composer-install ## Initial project setup (build, start, install dependencies)
	@echo "$(GREEN)Project setup complete!$(NC)"
	@echo "$(BLUE)Application is running at http://localhost:8080$(NC)"

init: setup cache-warmup ## Initialize project (setup + cache warmup)
	@echo "$(GREEN)Project initialized successfully!$(NC)"
