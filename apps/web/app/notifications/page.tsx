import { AppShell } from '@/components/shell';

const notifications = [
  'New order synchronized from Shopify store DZ-01',
  'Agent registration waiting for approval',
  'Achievement unlocked: Neon Closer',
  'Withdrawal approved via BaridiMob',
  'System alert: webhook retries exceeded for Store B'
];

export default function NotificationsPage() {
  return (
    <AppShell role="Notifications">
      <section className="space-y-4">
        {notifications.map((notification) => (
          <div className="neon-card flex items-center justify-between" key={notification}>
            <p>{notification}</p>
            <span className="neon-pill">In-app + Email</span>
          </div>
        ))}
      </section>
    </AppShell>
  );
}
