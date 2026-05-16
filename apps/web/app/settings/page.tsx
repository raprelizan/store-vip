import { AppShell } from '@/components/shell';
const settings=['General','API keys','Webhooks','Commissions','Withdrawals','Roles & permissions','Notifications','Security'];
export default function Settings(){return <AppShell role="Settings"><section className="grid gap-5 md:grid-cols-2 xl:grid-cols-4">{settings.map(s=><div className="neon-card" key={s}><h2 className="text-xl font-bold">{s}</h2><p className="mt-2 text-slate-300">Configurable admin module.</p></div>)}</section></AppShell>}
