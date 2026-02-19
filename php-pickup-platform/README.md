# Pickup Platform (PHP 8.3 Starter)

This is a modern, Ubuntu 24-friendly starting point for rebuilding the marketplace as a PHP project.

## Why this avoids legacy traps

- Targets **PHP 8.3** (actively maintained).
- Uses **PostgreSQL** with UUIDs and explicit enums.
- Uses `.env` for credentials and payment keys.
- Keeps payment integration settings externalized for M-Pesa + card providers.

## Quick start

1. Install dependencies:
   ```bash
   composer install
   cp .env.example .env
   ```
2. Set DB credentials in `.env`.
3. Apply schema:
   ```bash
   psql -h "$DB_HOST" -U "$DB_USERNAME" -d "$DB_DATABASE" -f database/migrations/001_initial_schema.sql
   ```
4. Run locally:
   ```bash
   composer serve
   ```
5. Health check:
   - `GET /health`

## Planned next implementation steps

- Registration + login endpoint with email-or-username login support.
- Role-based authorization (`admin`, `tasker`, `customer`).
- Task lifecycle endpoints for pickup workflow.
- M-Pesa STK push + callback endpoint and card payment adapter.
- Admin dashboard APIs for users/tasks/payments.
