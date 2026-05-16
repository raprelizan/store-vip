import Link from 'next/link';

type AuthCardProps = {
  mode: 'login' | 'register';
};

export function AuthCard({ mode }: AuthCardProps) {
  const isRegister = mode === 'register';

  return (
    <main className="flex min-h-screen items-center justify-center bg-cyber-grid bg-[length:42px_42px] p-6">
      <div className="absolute inset-0 -z-10 bg-[radial-gradient(circle_at_top,rgba(0,245,255,.25),transparent_32%),#050510]" />
      <section className="neon-card w-full max-w-md">
        <Link href="/" className="text-2xl font-black text-cyan-200">STORE<span className="text-purple-300">VIP</span></Link>
        <h1 className="mt-6 text-3xl font-black">{isRegister ? 'Create agent account' : 'Welcome back'}</h1>
        <p className="mt-2 text-sm text-slate-400">
          {isRegister ? 'Agent registrations stay pending until an admin approves access.' : 'Sign in to manage COD confirmations and call-center operations.'}
        </p>
        <form className="mt-8 space-y-4">
          {isRegister && <Field label="Full name" placeholder="Sara Benali" />}
          <Field label="Email" placeholder="agent@storevip.local" type="email" />
          <Field label="Password" placeholder="••••••••" type="password" />
          <button className="neon-button w-full" type="button">{isRegister ? 'Request approval' : 'Login'}</button>
        </form>
        <p className="mt-5 text-center text-sm text-slate-400">
          {isRegister ? 'Already approved?' : 'Need an agent account?'}{' '}
          <Link className="text-cyan-200" href={isRegister ? '/login' : '/register'}>{isRegister ? 'Login' : 'Register'}</Link>
        </p>
      </section>
    </main>
  );
}

function Field({ label, placeholder, type = 'text' }: { label: string; placeholder: string; type?: string }) {
  return (
    <label className="block text-sm text-slate-300">
      {label}
      <input className="mt-2 w-full rounded-2xl border border-cyan-300/20 bg-black/40 px-4 py-3 text-slate-100 outline-none transition focus:border-cyan-300/60" placeholder={placeholder} type={type} />
    </label>
  );
}
