import { AppShell } from '@/components/shell';
import { KpiGrid, PerformanceCharts } from '@/components/dashboard';

export default function AnalyticsPage() {
  return (
    <AppShell role="Analytics">
      <KpiGrid />
      <PerformanceCharts />
      <section className="mt-6 grid gap-5 md:grid-cols-3">
        {['Daily reports', 'Weekly reports', 'Monthly reports', 'Revenue / P&L', 'Agent performance', 'CSV / Excel / PDF exports'].map((report) => (
          <div className="neon-card" key={report}>
            <h2 className="text-xl font-bold">{report}</h2>
            <p className="mt-2 text-sm text-slate-400">Scheduled export, filters, and admin-only financial visibility.</p>
          </div>
        ))}
      </section>
    </AppShell>
  );
}
