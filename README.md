# Store VIP COD SaaS

Enterprise-grade Cash On Delivery order confirmation and call-center operations platform.

This repository now includes two deployment tracks:

1. **Modern SaaS monorepo** for the requested production platform:
   - `apps/web`: Next.js + TypeScript + TailwindCSS + Framer Motion + Recharts neon cyberpunk UI.
   - `apps/api`: NestJS + TypeScript + Socket.IO + JWT-ready authentication + webhook/order workflow modules.
   - `prisma/schema.prisma`: PostgreSQL schema for SaaS operations.
   - `docker-compose.yml`: PostgreSQL and Redis local services.
2. **Legacy shared-hosting PHP storefront** retained under `app/`, `public/`, `config/`, `database/migrations/001_create_tables.sql`, and `tests/`.

## SaaS Features

- Multi-agent and multi-admin COD order confirmation.
- Realtime order synchronization via signed webhooks and Socket.IO events.
- Admin dashboard, agent dashboard, agent management, analytics, achievements, activity logs, notifications, order queue, withdrawal center, settings, and API docs.
- Order lock system with configurable expiration fields.
- Confirm, reject, no-answer, wrong-number, fake, and duplicate workflows.
- Mandatory rejection reasons enforced in the API service.
- Notes, activity logs, role permissions, multi-store API keys, achievements, notifications, settings, and sessions in Prisma.
- Neon dark UI with glassmorphism, animated gradients, responsive layouts, charts, dashboards, and Coming Soon AI/communication modules.

## Quick Start

```bash
cp .env.example .env
npm install
docker compose up -d
npm run prisma:generate
npm run prisma:seed
npm run dev:api
npm run dev:web
```

- Web: `http://localhost:3000`
- API: `http://localhost:4000/api/v1`
- Realtime namespace: `ws://localhost:4000/realtime`

## Key API Examples

```http
POST /api/v1/webhooks/orders
x-store-key: <store-api-key>
x-signature: <hmac-sha256-json-payload>
```

```http
GET /api/v1/orders/queue
POST /api/v1/orders/:id/lock
PATCH /api/v1/orders/:id/decision
GET /api/v1/analytics/dashboard
GET /api/v1/agents
GET /api/v1/stores
POST /api/v1/withdrawals
PATCH /api/v1/withdrawals/:id/decision
```

See `docs/api.md` for the expanded API surface and realtime events.

## Legacy PHP Tests

```bash
php tests/Feature/OrderCreationTest.php
php tests/Feature/AdminLoginTest.php
```

These require a configured `.env` and database for the legacy PHP app.
