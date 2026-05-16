import Link from 'next/link';
import { ReactNode } from 'react';
import { Activity, Bell, Boxes, ChartNoAxesCombined, ClipboardList, KeyRound, Settings, Store, Trophy, Users, WalletCards } from 'lucide-react';

const nav = [
  ['Admin', '/admin', ChartNoAxesCombined],
  ['Agent', '/agent', ClipboardList],
  ['Agents', '/agents', Users],
  ['Orders', '/orders', Boxes],
  ['Stores', '/stores', Store],
  ['Analytics', '/analytics', ChartNoAxesCombined],
  ['Withdrawals', '/withdrawals', WalletCards],
  ['Achievements', '/achievements', Trophy],
  ['Activity', '/activity', Activity],
  ['Notifications', '/notifications', Bell],
  ['Settings', '/settings', Settings],
  ['API Docs', '/api-docs', KeyRound]
];

export function AppShell({ children, role }: { children: ReactNode; role: string }) {
  return (
    <main className="min-h-screen bg-cyber-grid bg-[length:40px_40px]">
      <div className="fixed inset-0 -z-10 bg-[radial-gradient(circle_at_15%_10%,rgba(0,245,255,.18),transparent_28%),radial-gradient(circle_at_90%_5%,rgba(168,85,247,.2),transparent_32%),#050510]" />
      <div className="grid min-h-screen lg:grid-cols-[280px_1fr]">
        <aside className="border-r border-cyan-300/10 bg-black/30 p-6 backdrop-blur-xl">
          <Link href="/" className="text-2xl font-black text-cyan-200">STORE<span className="text-purple-300">VIP</span></Link>
          <p className="mt-2 text-sm text-slate-400">{role} operations console</p>
          <nav className="mt-8 space-y-2">
            {nav.map(([label, href, Icon]) => (
              <Link key={href as string} href={href as string} className="flex items-center gap-3 rounded-2xl border border-transparent px-4 py-3 text-slate-300 transition hover:border-cyan-300/20 hover:bg-cyan-300/10">
                <Icon size={18} />
                {label as string}
              </Link>
            ))}
          </nav>
          <div className="neon-card mt-8 p-4">
            <Trophy className="text-yellow-300" />
            <p className="mt-2 font-bold">Top performer bonus</p>
            <p className="text-sm text-slate-400">500 confirmations badge unlocks commission booster.</p>
          </div>
        </aside>
        <section className="p-5 md:p-8">
          <header className="mb-8 flex flex-wrap items-center justify-between gap-4">
            <div>
              <p className="text-sm text-cyan-200">Realtime synchronized</p>
              <h1 className="text-3xl font-black">{role} Dashboard</h1>
            </div>
            <div className="flex items-center gap-3 rounded-full border border-cyan-300/20 bg-white/5 px-4 py-2">
              <span className="h-2 w-2 animate-pulse rounded-full bg-cyan-300" />
              <Bell size={16} /> 18 live events
            </div>
          </header>
          {children}
        </section>
      </div>
    </main>
  );
}
