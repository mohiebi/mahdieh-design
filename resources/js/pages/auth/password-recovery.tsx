import { Head, Link, useForm } from '@inertiajs/react';
import type { FormEvent } from 'react';
import { Footer } from '@/components/components/Contact';
import { Nav } from '@/components/components/Nav';
import { pageClass, pageDir } from '@/lib/i18n';

type Props = {
  locale: 'en' | 'de';
  token?: string;
  email?: string;
  linkRequested?: boolean;
};

const copy = {
  en: {
    request: 'Forgot password',
    reset: 'Reset password',
    email: 'Email',
    password: 'New password',
    confirmation: 'Confirm new password',
    send: 'Send reset link',
    sent: 'If an account exists for that email, a reset link will be sent.',
    login: 'Back to log in',
  },
  de: {
    request: 'Passwort vergessen',
    reset: 'Passwort zurücksetzen',
    email: 'E-Mail',
    password: 'Neues Passwort',
    confirmation: 'Neues Passwort bestätigen',
    send: 'Link anfordern',
    sent: 'Wenn ein Konto mit dieser E-Mail-Adresse existiert, wird ein Link zum Zurücksetzen gesendet.',
    login: 'Zurück zur Anmeldung',
  },
};

export default function PasswordRecovery({ locale, token, email = '', linkRequested = false }: Props) {
  const t = copy[locale];
  const title = token ? t.reset : t.request;
  const form = useForm({ email, locale, token: token ?? '', password: '', password_confirmation: '' });
  const inputClass = 'mt-3 w-full border-b border-border bg-transparent pb-4 font-display text-2xl outline-none focus:border-foreground';

  function submit(event: FormEvent) {
    event.preventDefault();
    form.post(token ? '/reset-password' : '/forgot-password', {
      onFinish: () => form.reset('password', 'password_confirmation'),
    });
  }

  return (
    <div dir={pageDir(locale)} lang={locale} className={pageClass(locale)}>
      <Head title={title} />
      {token && <Head><meta name="referrer" content="no-referrer" /></Head>}
      <Nav locale={locale} />
      <main className="px-6 pt-32 pb-24 lg:px-12 lg:pt-44">
        <section className="mx-auto max-w-[760px]">
          <h1 className="mb-10 font-display text-6xl leading-[0.9] md:text-8xl">
            {title}<span className="text-accent">.</span>
          </h1>
          <form onSubmit={submit} className="space-y-8 border-t border-border pt-10">
            {linkRequested && <p role="status">{t.sent}</p>}
            <label className="block">
              {t.email}
              <input required type="email" autoComplete="email" className={inputClass} value={form.data.email} onChange={(event) => form.setData('email', event.target.value)} />
              {form.errors.email && <span className="mt-2 block text-sm text-accent">{form.errors.email}</span>}
            </label>
            {token && (['password', 'password_confirmation'] as const).map((field) => (
              <label key={field} className="block">
                {field === 'password' ? t.password : t.confirmation}
                <input required type="password" autoComplete="new-password" className={inputClass} value={form.data[field]} onChange={(event) => form.setData(field, event.target.value)} />
                {form.errors[field] && <span className="mt-2 block text-sm text-accent">{form.errors[field]}</span>}
              </label>
            ))}
            {form.errors.token && (
              <p role="alert" className="text-sm text-accent">
                {form.errors.token}{' '}
                <Link className="underline" href={`/forgot-password?locale=${locale}`}>{t.send}</Link>
              </p>
            )}
            <div className="flex flex-wrap items-center justify-between gap-4">
              <Link href={`/login?locale=${locale}`} className="text-sm underline">{t.login}</Link>
              <button disabled={form.processing} className="site-button site-button-primary">{token ? t.reset : t.send}</button>
            </div>
          </form>
        </section>
      </main>
      <Footer locale={locale} />
    </div>
  );
}
