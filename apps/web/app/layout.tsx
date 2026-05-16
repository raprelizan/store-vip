import './globals.css';
import type { Metadata } from 'next';

export const metadata: Metadata = {
  title: 'Store VIP COD Command Center',
  description: 'Realtime COD order confirmation, call center, analytics, withdrawals, and multi-store operations platform.',
  openGraph: { title: 'Store VIP', description: 'Cyberpunk SaaS for COD order confirmation teams.' }
};

export default function RootLayout({ children }: Readonly<{ children: React.ReactNode }>) {
  return <html lang="en"><body>{children}</body></html>;
}
