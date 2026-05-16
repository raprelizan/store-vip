# Store VIP COD SaaS Architecture

Store VIP is structured as a deployment-ready SaaS monorepo:

- `apps/web`: Next.js, TypeScript, TailwindCSS, Framer Motion, Recharts, and shadcn-ready component patterns for the neon landing page, admin dashboard, agent dashboard, order management, withdrawals, settings, future modules, and API documentation.
- `apps/api`: NestJS, TypeScript, JWT authentication, Socket.IO gateway, webhook ingestion, order queue, order locking, decision workflow, activity logging, and rate-limit-ready modules.
- `prisma/schema.prisma`: PostgreSQL schema for users, roles, permissions, stores, orders, notes, logs, withdrawals, achievements, notifications, settings, and sessions.
- `docker-compose.yml`: local PostgreSQL and Redis services.

## Realtime flow

1. External store sends a signed webhook with `x-store-key` and `x-signature`.
2. API validates the API key and HMAC signature.
3. New order is persisted with `NEW` status.
4. Socket.IO broadcasts `orders.created` to dashboards.
5. Agents lock orders before processing; locks have `expiresAt` and are indexed for cleanup.
6. Decisions broadcast `orders.updated`, persist audit logs, and remove active locks.

## Security baseline

- JWT access tokens and refresh-session table.
- Pending agent approval via `UserStatus` and `isApproved`.
- Granular RBAC through `Role`, `Permission`, and `RolePermission`.
- Prisma parameterization for SQL injection protection.
- Nest validation pipe to strip unknown payload fields.
- Throttler module for rate limiting.
- Activity logs include IP/device metadata fields.

## Completed modules in this iteration

- Agent approval and performance endpoints.
- Withdrawal request/approval/rejection endpoints.
- Dynamic role and permission endpoints.
- Analytics dashboard and top-agent endpoints.
- Settings and notifications endpoints.
- Commission ledger entries on confirmed orders.
- Prisma seed script for roles, permissions, default admin, demo store, achievements, and lock timeout settings.
