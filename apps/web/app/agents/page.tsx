import { AppShell } from '@/components/shell';
import { AgentDirectory } from '@/components/operations';

export default function AgentsPage() {
  return (
    <AppShell role="Agent Management">
      <section className="mb-6 grid gap-4 md:grid-cols-4">
        {['Pending approvals', 'Active agents', 'Supervisors', 'Suspended'].map((label, index) => (
          <div className="neon-card" key={label}>
            <p className="text-sm text-slate-400">{label}</p>
            <b className="mt-3 block text-3xl text-cyan-100">{[6, 42, 5, 2][index]}</b>
          </div>
        ))}
      </section>
      <AgentDirectory />
    </AppShell>
  );
}
