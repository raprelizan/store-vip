import { AppShell } from '@/components/shell';

export default function ApiDocs() {
  return (
    <AppShell role="API Documentation">
      <div className="neon-card">
        <h2 className="text-2xl font-bold">REST + Webhooks</h2>
        <pre className="mt-4 overflow-x-auto rounded-2xl bg-black/50 p-4 text-cyan-100">{`POST /api/v1/webhooks/orders
x-store-key: <store-api-key>
x-signature: <hmac-sha256-json-payload>

{ "customerName": "Nadia", "phone": "+213...", "products": [{"sku":"A1","quantity":2}], "price": 78.2 }

Webhook signature: HMAC-SHA256(JSON.stringify(payload), store.webhookSecret)
Realtime events: orders.created, orders.updated, notifications.created`}</pre>
      </div>
    </AppShell>
  );
}
