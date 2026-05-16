# Store VIP API Surface

Base URL: `/api/v1`

## Authentication

- `POST /auth/register` creates a pending agent account.
- `POST /auth/login` returns a JWT for approved users.
- `POST /auth/password-reset` records a reset request and returns a safe generic response.
- `PATCH /auth/verify-email/:userId` marks the account email as verified.

## Orders

- `GET /orders/queue` returns realtime-callable COD orders.
- `POST /orders/:id/lock` locks an order for an agent until `expiresAt`.
- `PATCH /orders/:id/decision` confirms or rejects an order; rejection-like statuses require a reason.

## Webhooks

`POST /webhooks/orders` accepts external store orders with:

- `x-store-key`: store API key.
- `x-signature`: `HMAC-SHA256(JSON.stringify(payload), store.webhookSecret)`.

The controller validates the store, validates the signature, creates the order, and broadcasts `orders.created`.

## Operations

- `GET /agents`, `PATCH /agents/:id/approve`, `GET /agents/:id/performance`.
- `GET /withdrawals`, `POST /withdrawals`, `PATCH /withdrawals/:id/decision`.
- `GET /roles`, `POST /roles`, `PATCH /roles/assign`, `GET /roles/permissions`.
- `GET /analytics/dashboard`, `GET /analytics/top-agents`.
- `GET /stores`, `POST /stores`, `PATCH /stores/:id/rotate-keys`.
- `GET /settings`, `PUT /settings`.
- `GET /notifications`, `POST /notifications`, `PATCH /notifications/:id/read`.

## Realtime events

Socket.IO namespace: `/realtime`

- `orders.created`
- `orders.updated`
- `notifications.created`
