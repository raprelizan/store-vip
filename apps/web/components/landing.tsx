'use client';
import { motion } from 'framer-motion';
import { Activity, Bell, Bot, Lock, RadioTower, ShieldCheck, Trophy, WalletCards } from 'lucide-react';
import Link from 'next/link';
import { upcoming } from '@/lib/data';

const features = [
  ['Realtime order sync', RadioTower, 'REST APIs, webhooks, API keys, Socket.IO events, and live notifications for every store.'],
  ['Call center workflow', Activity, 'Temporary order locks, mandatory rejection reasons, preserved notes, and activity timelines.'],
  ['Role permissions', ShieldCheck, 'Admins can create roles, assign granular permissions, and audit sensitive actions.'],
  ['Withdrawals', WalletCards, 'Cash, CCP, BaridiMob, bank, Binance, and USDT requests with approval notes.'],
  ['Achievements', Trophy, 'Badges, bonuses, leaderboards, top performer rewards, and reward history.'],
  ['Security', Lock, 'JWT sessions, rate limiting, password hashing, audit logs, CSRF/XSS protections, and Prisma SQL safety.']
];

export function LandingPage() {
  return <main className="min-h-screen overflow-hidden bg-cyber-grid bg-[length:44px_44px]">
    <div className="absolute inset-0 -z-10 bg-[radial-gradient(circle_at_top_left,rgba(0,245,255,.24),transparent_30%),radial-gradient(circle_at_top_right,rgba(255,43,214,.22),transparent_34%),linear-gradient(180deg,#050510,#09091a_45%,#050510)]" />
    <nav className="mx-auto flex w-11/12 max-w-7xl items-center justify-between py-6">
      <Link href="/" className="text-xl font-black tracking-wider text-cyan-200">STORE<span className="text-purple-300">VIP</span></Link>
      <div className="hidden gap-6 text-sm text-slate-300 md:flex"><a href="#features">Features</a><a href="#pricing">Pricing</a><a href="#faq">FAQ</a><a href="#contact">Contact</a></div>
      <div className="flex gap-3"><Link className="neon-button py-2" href="/agent">Agent</Link><Link className="neon-button py-2" href="/admin">Admin</Link></div>
    </nav>
    <section className="mx-auto grid w-11/12 max-w-7xl items-center gap-10 py-16 lg:grid-cols-[1.05fr_.95fr]">
      <motion.div initial={{opacity:0,y:24}} animate={{opacity:1,y:0}} transition={{duration:.7}}>
        <span className="neon-pill">Realtime COD confirmation SaaS</span>
        <h1 className="mt-6 text-5xl font-black leading-tight md:text-7xl">Neon command center for COD call teams.</h1>
        <p className="mt-6 max-w-2xl text-lg text-slate-300">Synchronize orders instantly, lock calls between agents, confirm or reject with reasons, automate commissions, manage withdrawals, and monitor every store from one futuristic dashboard.</p>
        <div className="mt-8 flex flex-wrap gap-4"><Link className="neon-button" href="/admin">Launch dashboard</Link><Link className="neon-button border-purple-300/40 text-purple-100" href="/api-docs">View API docs</Link></div>
        <div className="mt-10 grid grid-cols-3 gap-4 text-center"><Stat n="24/7" l="Realtime sync"/><Stat n="99.9%" l="Audit coverage"/><Stat n="58" l="Wilaya-ready"/></div>
      </motion.div>
      <motion.div className="neon-card" initial={{opacity:0,scale:.96}} animate={{opacity:1,scale:1}} transition={{duration:.7,delay:.1}}>
        <div className="flex items-center justify-between"><h2 className="text-2xl font-bold">Live order radar</h2><span className="animate-pulse rounded-full bg-cyan-300/20 px-3 py-1 text-cyan-200">Socket.IO live</span></div>
        {['New COD order from Shopify','Agent Sara locked COD-10491','Achievement unlocked: 500 confirmations','Withdrawal approved: USDT'].map((item,i)=><div key={item} className="mt-4 rounded-2xl border border-white/10 bg-black/30 p-4"><div className="flex items-center gap-3"><Bell className="text-cyan-300" size={18}/><span>{item}</span><span className="ml-auto text-xs text-slate-400">{i+1}m</span></div></div>)}
      </motion.div>
    </section>
    <section id="features" className="mx-auto w-11/12 max-w-7xl py-14"><SectionTitle eyebrow="Platform" title="Everything COD operations need"/><div className="grid gap-5 md:grid-cols-2 lg:grid-cols-3">{features.map(([title,Icon,body])=><article className="neon-card" key={title as string}><Icon className="mb-4 text-cyan-300"/><h3 className="text-xl font-bold">{title as string}</h3><p className="mt-2 text-slate-300">{body as string}</p></article>)}</div></section>
    <section className="mx-auto w-11/12 max-w-7xl py-14"><SectionTitle eyebrow="Screenshots" title="Admin, agent, analytics, and finance views"/><div className="grid gap-5 md:grid-cols-3">{['Admin dashboard','Agent workspace','Withdrawal center'].map(x=><div className="neon-card h-56" key={x}><div className="h-full rounded-2xl border border-cyan-300/20 bg-gradient-to-br from-cyan-400/20 via-purple-500/10 to-pink-500/20 p-5"><p className="text-lg font-bold">{x}</p><div className="mt-8 h-3 w-3/4 rounded bg-cyan-200/40"/><div className="mt-4 h-3 w-1/2 rounded bg-purple-200/40"/></div></div>)}</div></section>
    <section id="pricing" className="mx-auto w-11/12 max-w-7xl py-14"><SectionTitle eyebrow="Pricing" title="Scale from boutique store to enterprise call center"/><div className="grid gap-5 md:grid-cols-3">{['Starter $49','Growth $149','Enterprise Custom'].map((p,i)=><div className="neon-card" key={p}><h3 className="text-2xl font-bold">{p}</h3><p className="mt-3 text-slate-300">{i===0?'1 store, 5 agents, core order sync.':i===1?'10 stores, analytics, withdrawals, achievements.':'SLA, custom roles, dedicated integrations, SSO-ready.'}</p><button className="neon-button mt-6 w-full">Choose plan</button></div>)}</div></section>
    <section className="mx-auto w-11/12 max-w-7xl py-14"><SectionTitle eyebrow="Future modules" title="Coming Soon"/><div className="grid gap-3 md:grid-cols-4">{upcoming.map(x=><div className="rounded-2xl border border-dashed border-purple-300/30 bg-purple-400/5 p-4 text-slate-300" key={x}><Bot className="mb-2 text-purple-300" size={18}/>{x}<span className="ml-2 text-xs text-cyan-200">Coming Soon</span></div>)}</div></section>
    <section id="faq" className="mx-auto w-11/12 max-w-7xl py-14"><SectionTitle eyebrow="FAQ" title="Built for production operations"/><div className="grid gap-5 md:grid-cols-2">{['How do stores connect? Via REST API, signed webhooks, and per-store API keys.','Can admins approve agents? Yes, agent accounts remain pending until an admin approval workflow changes status.','Does locking prevent duplicate calls? Yes, locks are temporary and expire automatically based on admin configuration.','Can reports be exported? Daily, weekly, monthly, CSV, Excel, and PDF export endpoints are planned in the API.'].map(q=><p className="neon-card" key={q}>{q}</p>)}</div></section>
    <section id="contact" className="mx-auto w-11/12 max-w-7xl py-16 text-center"><SectionTitle eyebrow="Contact" title="Ready to confirm more COD orders?"/><p className="text-slate-300">Policies, data processing terms, support SLAs, and implementation help are available for every plan.</p><Link className="neon-button mt-8 inline-block" href="mailto:sales@storevip.local">Contact sales</Link></section>
  </main>;
}
function Stat({n,l}:{n:string;l:string}){return <div className="neon-card p-4"><b className="text-2xl text-cyan-200">{n}</b><p className="text-xs text-slate-400">{l}</p></div>}
function SectionTitle({eyebrow,title}:{eyebrow:string;title:string}){return <div className="mb-8"><span className="neon-pill">{eyebrow}</span><h2 className="mt-4 text-3xl font-black md:text-5xl">{title}</h2></div>}
