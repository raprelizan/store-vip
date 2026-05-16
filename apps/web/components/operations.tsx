import { Activity, Bell, CheckCircle2, CircleDollarSign, ShieldCheck, Trophy, UserCheck } from 'lucide-react';

export const agentRows = [
  { name: 'Sara Benali', role: 'Agent', success: '94%', confirmed: 812, earnings: '$2,940', status: 'Online' },
  { name: 'Amine Khelifi', role: 'Supervisor', success: '88%', confirmed: 641, earnings: '$2,110', status: 'Reviewing' },
  { name: 'Lina Haddad', role: 'Agent', success: '83%', confirmed: 524, earnings: '$1,880', status: 'Pending payout' }
];

export function AgentDirectory() {
  return (
    <div className="neon-card overflow-hidden">
      <div className="mb-4 flex items-center justify-between">
        <h2 className="text-xl font-bold">Agents & supervisors</h2>
        <span className="neon-pill"><UserCheck size={14} className="inline" /> approval queue: 6</span>
      </div>
      <div className="overflow-x-auto">
        <table className="w-full text-left text-sm">
          <thead className="text-cyan-200"><tr>{['Name', 'Role', 'Success', 'Confirmed', 'Earnings', 'Status'].map((head) => <th className="border-b border-cyan-300/10 p-3" key={head}>{head}</th>)}</tr></thead>
          <tbody>{agentRows.map((agent) => <tr className="hover:bg-cyan-300/5" key={agent.name}><td className="p-3 font-semibold">{agent.name}</td><td className="p-3">{agent.role}</td><td className="p-3">{agent.success}</td><td className="p-3">{agent.confirmed}</td><td className="p-3">{agent.earnings}</td><td className="p-3"><span className="neon-pill">{agent.status}</span></td></tr>)}</tbody>
        </table>
      </div>
    </div>
  );
}

export function AchievementBoard() {
  const items = [
    ['100 confirmations', 'Bronze Caller', '100%'],
    ['500 confirmations', 'Neon Closer', '82%'],
    ['1000 confirmations', 'COD Legend', '51%'],
    ['Monthly top performer', 'Reward eligibility', '64%']
  ];

  return <section className="grid gap-5 md:grid-cols-2">{items.map(([goal, badge, progress]) => <div className="neon-card" key={goal}><Trophy className="text-yellow-300" /><h2 className="mt-3 text-xl font-bold">{badge}</h2><p className="text-slate-300">{goal}</p><div className="mt-4 h-3 rounded-full bg-white/10"><div className="h-3 rounded-full bg-gradient-to-r from-cyan-300 to-purple-400" style={{ width: progress }} /></div><p className="mt-2 text-sm text-cyan-200">{progress} complete</p></div>)}</section>;
}

export function ActivityTimeline() {
  const events = [
    ['LOGIN', 'Sara signed in from Chrome / Algiers IP', Activity],
    ['ORDER_CONFIRMED', 'COD-10492 confirmed and commission recorded', CheckCircle2],
    ['WITHDRAWAL_APPROVED', 'USDT withdrawal approved by Admin', CircleDollarSign],
    ['ROLE_UPDATED', 'Supervisor permissions updated', ShieldCheck],
    ['NOTIFICATION', 'Achievement unlocked broadcast sent', Bell]
  ];

  return <div className="neon-card"><h2 className="text-xl font-bold">Audit activity stream</h2><div className="mt-5 space-y-4">{events.map(([action, body, Icon]) => <div className="flex gap-4 rounded-2xl border border-white/10 bg-black/25 p-4" key={action as string}><Icon className="text-cyan-300" /><div><p className="font-semibold">{action as string}</p><p className="text-sm text-slate-400">{body as string}</p></div><span className="ml-auto text-xs text-slate-500">now</span></div>)}</div></div>;
}
