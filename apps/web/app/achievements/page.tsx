import { AppShell } from '@/components/shell';
import { AchievementBoard } from '@/components/operations';

export default function AchievementsPage() {
  return (
    <AppShell role="Achievements">
      <AchievementBoard />
      <div className="neon-card mt-6">
        <h2 className="text-xl font-bold">Leaderboard</h2>
        <p className="mt-2 text-slate-300">Monthly top performer rewards, badge history, bonus eligibility, and reward audit records.</p>
      </div>
    </AppShell>
  );
}
