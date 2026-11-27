import { useState } from 'react';
import { cmsService } from '../services/cmsService';
import type { WebsiteSettings } from '../types/cms';

type ContactProps = {
  settings?: WebsiteSettings | null;
};

type Status = 'idle' | 'sending' | 'sent' | 'error';

function ContactSection({ settings }: ContactProps) {
  const [form, setForm] = useState({ name: '', email: '', message: '', website: '' });
  const [status, setStatus] = useState<Status>('idle');
  const [error, setError] = useState('');

  const label = settings?.contact_label || 'SAY HELLO';
  const title = settings?.contact_title || "Let's talk.";
  const accent = settings?.contact_accent || 'Write to us.';
  const text = settings?.contact_text || 'Questions, ideas, or want to help the project? Send a message and it will land straight in our inbox.';
  const email = settings?.contact_email || 'mariondatu81@gmail.com';
  const phone = settings?.contact_phone;
  const address = settings?.physical_address;

  const update = (key: keyof typeof form) => (e: React.ChangeEvent<HTMLInputElement | HTMLTextAreaElement>) =>
    setForm({ ...form, [key]: e.target.value });

  const submit = async (e: React.FormEvent) => {
    e.preventDefault();
    setStatus('sending');
    setError('');
    try {
      await cmsService.sendContactMessage(form);
      setStatus('sent');
      setForm({ name: '', email: '', message: '', website: '' });
    } catch (err: any) {
      const msg = err.response?.data?.error || err.response?.data?.message || err.message || "We couldn't reach the server right now.";
      setError(msg);
      setStatus('error');
    }
  };

  const mailtoHref = `mailto:${email}?subject=${encodeURIComponent(`Message from ${form.name || 'the KapItBangon website'}`)}&body=${encodeURIComponent(`${form.message}\n\n${form.name}${form.email ? ` (${form.email})` : ''}`)}`;

  return (
    <section className="contact wrap" id="contact">
      <div className="contact-copy">
        <div className="section-label">{label}</div>
        <h2>{title}<br /><em>{accent}</em></h2>
        <p>{text}</p>
        <a className="contact-email" href={`mailto:${email}`}><span>✉</span>{email}</a>
        {phone && <div style={{ marginTop: 8, fontSize: 13, color: 'var(--muted)' }}>📞 {phone}</div>}
        {address && <div style={{ marginTop: 4, fontSize: 13, color: 'var(--muted)' }}>📍 {address}</div>}
      </div>

      {status === 'sent' ? (
        <div className="contact-card contact-done" role="status">
          <div className="success-icon">✓</div>
          <h3>Message sent!</h3>
          <p>Thank you for reaching out. We will reply to the email you gave as soon as we can.</p>
          <button className="button button-red" onClick={() => setStatus('idle')}>Send another</button>
        </div>
      ) : (
        <form className="contact-card" onSubmit={submit}>
          <label>Your name<input value={form.name} onChange={update('name')} required minLength={2} maxLength={80} autoComplete="name" /></label>
          <label>Your email<input type="email" value={form.email} onChange={update('email')} required maxLength={120} autoComplete="email" /></label>
          <label>Message<textarea value={form.message} onChange={update('message')} required minLength={10} maxLength={4000} rows={5} /></label>
          <input className="hp" tabIndex={-1} autoComplete="off" aria-hidden="true" value={form.website} onChange={update('website')} name="website" />
          {status === 'error' && <p className="form-error" role="alert">{error}</p>}
          {status === 'error' && <a className="contact-fallback" href={mailtoHref}>✉ Open your email app instead (your message is filled in)</a>}
          <button className="button button-red" disabled={status === 'sending'}>{status === 'sending' ? 'Sending…' : 'Send message'} <span>↗</span></button>
        </form>
      )}
    </section>
  );
}

export default ContactSection;
