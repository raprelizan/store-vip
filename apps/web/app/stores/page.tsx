import { AppShell } from '@/components/shell';

const stores = [
  ['DZ Shopify', 'sv_live_••••23a', '1,284 orders', 'Active'],
  ['WooCommerce Oran', 'sv_live_••••91c', '742 orders', 'Active'],
  ['Webhook Demo', 'sv_demo_••••000', '128 orders', 'Testing']
];

export default function StoresPage() {
  return (
    <AppShell role="Stores">
      <div className="neon-card overflow-x-auto">
        <div className="mb-4 flex items-center justify-between">
          <h2 className="text-xl font-bold">Multi-store API keys</h2>
          <button className="neon-button">Create store</button>
        </div>
        <table className="w-full text-left text-sm">
          <thead className="text-cyan-200"><tr>{['Store', 'API key', 'Orders', 'Status'].map((head) => <th className="border-b border-cyan-300/10 p-3" key={head}>{head}</th>)}</tr></thead>
          <tbody>{stores.map(([name, key, orders, status]) => <tr className="hover:bg-cyan-300/5" key={name}><td className="p-3 font-semibold">{name}</td><td className="p-3 font-mono">{key}</td><td className="p-3">{orders}</td><td className="p-3"><span className="neon-pill">{status}</span></td></tr>)}</tbody>
        </table>
      </div>
    </AppShell>
  );
}
