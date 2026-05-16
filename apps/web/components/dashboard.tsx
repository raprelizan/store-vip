'use client';

import { Area, AreaChart, Bar, BarChart, ResponsiveContainer, Tooltip, XAxis } from 'recharts';
import { chart, kpis, pipeline } from '@/lib/data';

export function KpiGrid() {
  return (
    <section className="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
      {kpis.map(([label, value, delta]) => (
        <div className="neon-card" key={label}>
          <p className="text-sm text-slate-400">{label}</p>
          <div className="mt-3 flex items-end justify-between">
            <b className="text-3xl text-cyan-100">{value}</b>
            <span className="neon-pill">{delta}</span>
          </div>
        </div>
      ))}
    </section>
  );
}

export function PerformanceCharts() {
  return (
    <section className="mt-6 grid gap-5 xl:grid-cols-2">
      <div className="neon-card">
        <h2 className="mb-4 text-xl font-bold">Weekly conversion</h2>
        <ResponsiveContainer width="100%" height={260}>
          <AreaChart data={chart}>
            <XAxis dataKey="day" stroke="#94a3b8" />
            <Tooltip contentStyle={{ background: '#0b1020', border: '1px solid rgba(0,245,255,.25)', borderRadius: 16 }} />
            <Area type="monotone" dataKey="confirmed" stroke="#00f5ff" fill="#00f5ff33" />
            <Area type="monotone" dataKey="rejected" stroke="#ff2bd6" fill="#ff2bd633" />
          </AreaChart>
        </ResponsiveContainer>
      </div>
      <div className="neon-card">
        <h2 className="mb-4 text-xl font-bold">Agent performance</h2>
        <ResponsiveContainer width="100%" height={260}>
          <BarChart data={chart}>
            <XAxis dataKey="day" stroke="#94a3b8" />
            <Tooltip contentStyle={{ background: '#0b1020', border: '1px solid rgba(168,85,247,.25)', borderRadius: 16 }} />
            <Bar dataKey="confirmed" fill="#a855f7" radius={[8, 8, 0, 0]} />
          </BarChart>
        </ResponsiveContainer>
      </div>
    </section>
  );
}

export function OrdersTable() {
  return (
    <div className="neon-card mt-6 overflow-hidden">
      <div className="mb-4 flex items-center justify-between">
        <h2 className="text-xl font-bold">Realtime order queue</h2>
        <span className="neon-pill">Locks expire in 10:00</span>
      </div>
      <div className="overflow-x-auto">
        <table className="w-full text-left text-sm">
          <thead className="text-cyan-200">
            <tr>{['Order', 'Customer', 'Phone', 'Wilaya', 'Total', 'Source', 'Status'].map((head) => <th className="border-b border-cyan-300/10 p-3" key={head}>{head}</th>)}</tr>
          </thead>
          <tbody>
            {pipeline.map((order) => (
              <tr className="transition hover:bg-cyan-300/5" key={order.id}>
                <td className="p-3 font-semibold">{order.id}</td>
                <td className="p-3">{order.customer}</td>
                <td className="p-3">{order.phone}</td>
                <td className="p-3">{order.wilaya}</td>
                <td className="p-3">{order.total}</td>
                <td className="p-3">{order.source}</td>
                <td className="p-3"><span className="neon-pill">{order.status}</span></td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>
    </div>
  );
}
