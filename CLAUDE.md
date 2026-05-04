# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

PilaPH is a queue management system. It's a Dockerized monorepo with a Laravel 12 API backend and a Next.js 16 frontend.

## Development Environment

All services run via Docker Compose. The stack:
- **backend** (PHP 8.3-FPM) — Laravel API at `localhost:8000`
- **frontend** (Node 22) — Next.js at `localhost:3000`
- **mysql** (MySQL 8.0) at `localhost:3306`
- **redis** (Alpine) at `localhost:6379`
- **nginx** — reverse proxy in front of PHP-FPM
- **phpmyadmin** at `localhost:8080`

```bash
# Start all services
docker compose up -d

# Rebuild after Dockerfile changes
docker compose up -d --build
```

## Common Commands

All backend commands run inside the container:

```bash
# Backend shell
docker compose exec backend bash

# Run tests (Pest)
docker compose exec backend php artisan test
# Single test file
docker compose exec backend php artisan test --filter=AuthenticationControllerTest

# Lint (Pint)
docker compose exec backend ./vendor/bin/pint

# Migrations
docker compose exec backend php artisan migrate
docker compose exec backend php artisan migrate:fresh --seed

# Composer
docker compose exec backend composer install

# Frontend
docker compose exec frontend npm install
docker compose exec frontend npm run lint
```

Tests use SQLite in-memory (configured in `phpunit.xml`), not the MySQL container.

## Architecture

### Backend (Laravel 12)

Uses a **Repository + Service** pattern with interface contracts:

- **Controllers** (`app/Http/Controllers/API/V1/`) — thin, delegate to services. Use the `ApiResponse` trait for consistent JSON envelope (`{success, message, data}`).
- **Services** (`app/Services/`) — business logic. Each has a contract interface in `Services/Contracts/`.
- **Repositories** (`app/Repositories/`) — data access extending `BaseRepository`. Each has a contract interface in `Repositories/Contracts/`.
- **Data** (`app/Data/`) — Spatie Laravel Data DTOs for type-safe data transfer between layers.
- **Requests** (`app/Http/Requests/`) — form request validation.
- **Resources** (`app/Http/Resources/`) — API response transformation.

Bindings for service/repository interfaces live in `ServiceServiceProvider` (registered in `bootstrap/app.php`).

API routes are versioned under `/api/v1/` (see `routes/api.php`). Auth uses Laravel Sanctum with access + refresh token pairs.

### Frontend (Next.js 16 + React 19)

App Router with Tailwind CSS v4. Early stage — currently the default Next.js scaffold at `frontend/app/`.

**Important:** This uses Next.js 16 which has breaking changes from earlier versions. Always read `node_modules/next/dist/docs/` before writing Next.js code (per `AGENTS.md`).

### Domain Models

The core domain models: Organization, Service, ServiceSteps, Counter, Operator, User, Profile. These represent a queue system where organizations have services with step-based workflows served at counters by operators.
