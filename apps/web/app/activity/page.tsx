import { AppShell } from '@/components/shell';
import { ActivityTimeline } from '@/components/operations';

export default function ActivityPage() {
  return (
    <AppShell role="Activity Logs">
      <ActivityTimeline />
    </AppShell>
  );
}
