# Pickup Platform (PHP 8.3 Starter)

This is a modern, Ubuntu 24-friendly PHP starter for rebuilding the marketplace with PostgreSQL, clean `.env` config, and production-safe debugging defaults.

## What is now ready

- **Direct PostgreSQL import file**: `database/database.sql` (schema + baseline seed data).
- **App bootstrap + routing** with JSON responses.
- **Health endpoints** for app and database checks:
  - `GET /health`
  - `GET /health/db`
- **Production/development debug behavior** via `.env` (`APP_ENV`, `APP_DEBUG`).
- **Apache rewrite support** in `public/.htaccess` for routes.

## 1) Live deployment layout (Hestia / Apache)

Deploy this folder as a project and set the web root to:

- `<project>/public`

Do **not** set the web root to the repository root.

## 2) Install dependencies

```bash
composer install --no-dev --optimize-autoloader
cp .env.example .env
```

Update `.env` with your real DB + payment credentials.

## 3) Direct SQL import (dashboard or CLI)

Use this file for one-shot import:

- `database/database.sql`

CLI example:

```bash
psql -h 127.0.0.1 -U pickup_user -d pickup_platform -f database/database.sql
```

## 4) Validate live status

- App health: `https://your-domain/health`
- DB health: `https://your-domain/health/db`

If `APP_DEBUG=true`, internal errors are returned in JSON for easier debugging. In production keep `APP_DEBUG=false`.

## Runtime notes

- Targets **PHP 8.3+**.
- Targets **PostgreSQL 16+**.
- Uses timezone from `.env` (`APP_TIMEZONE`, default `Africa/Nairobi`).

## Next implementation steps

- Registration and login (email **or** username).
- Role-based authorization (`admin`, `tasker`, `customer`).
- Pickup task lifecycle endpoints.
- M-Pesa STK + callback and card payment adapters.
