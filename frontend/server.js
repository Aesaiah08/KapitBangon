import 'dotenv/config';
import express from 'express';
import cors from 'cors';
import Stripe from 'stripe';
import { smtpConfigured, createTransporter, explainMailError } from './mailer.js';

const app = express();
const port = Number(process.env.PORT || 4242);
const allowedOrigin = process.env.CLIENT_ORIGIN || 'http://localhost:5173';

app.use(cors({ origin: allowedOrigin }));
app.use(express.json());

const stripeKey = process.env.STRIPE_SECRET_KEY;
const stripe = stripeKey && stripeKey !== 'sk_test_replace_me'
  ? new Stripe(stripeKey)
  : null;

app.get('/api/health', (_req, res) => {
  res.json({ ok: true, stripeConfigured: Boolean(stripe), emailConfigured: smtpConfigured });
});

// ---- Contact form -> email (SMTP via nodemailer) ----
const sentLog = new Map(); // ip -> timestamps (simple in-memory rate limit)
const tooMany = (ip) => {
  const now = Date.now();
  const recent = (sentLog.get(ip) || []).filter((t) => now - t < 60 * 60 * 1000);
  sentLog.set(ip, recent);
  if (recent.length >= 5) return true;
  recent.push(now);
  return false;
};
const clean = (v, max) => String(v ?? '').replace(/[\r\n]+/g, ' ').trim().slice(0, max);

app.post('/api/contact', async (req, res) => {
  try {
    const { name, email, message, website } = req.body || {};
    if (website) return res.json({ ok: true }); // honeypot: bots fill this hidden field

    const cleanName = clean(name, 80);
    const cleanEmail = clean(email, 120);
    const cleanMessage = String(message ?? '').trim().slice(0, 4000);
    if (cleanName.length < 2) return res.status(400).json({ error: 'Please enter your name.' });
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(cleanEmail)) return res.status(400).json({ error: 'Please enter a valid email address.' });
    if (cleanMessage.length < 10) return res.status(400).json({ error: 'Your message is a bit short. Please write at least 10 characters.' });

    if (!smtpConfigured) {
      return res.status(503).json({ error: 'Email is not set up yet. Add the SMTP settings to the .env file and restart the server.' });
    }
    if (tooMany(req.ip)) return res.status(429).json({ error: 'Too many messages. Please try again later.' });

    const transporter = await createTransporter();

    await transporter.sendMail({
      from: process.env.CONTACT_FROM || `KapItBangon Website <${process.env.SMTP_USER}>`,
      to: process.env.CONTACT_TO || process.env.SMTP_USER,
      replyTo: `${cleanName} <${cleanEmail}>`,
      subject: `KapItBangon message from ${cleanName}`,
      text: `Name: ${cleanName}\nEmail: ${cleanEmail}\n\n${cleanMessage}\n`
    });

    res.json({ ok: true });
  } catch (error) {
    console.error('Contact email error:', explainMailError(error));
    res.status(500).json({ error: 'We could not send your message. Please try again, or email us directly.' });
  }
});

app.post('/api/create-payment-intent', async (req, res) => {
  try {
    if (!stripe) {
      return res.status(503).json({ error: 'Stripe is not configured yet. Add your test secret key to the .env file and restart the server.' });
    }

    const amount = Number(req.body?.amount);
    // Donation amounts are entered in PHP. Stripe expects the smallest currency unit.
    if (!Number.isInteger(amount) || amount < 100 || amount > 100000) {
      return res.status(400).json({ error: 'Enter a donation between ₱100 and ₱100,000.' });
    }

    const paymentIntent = await stripe.paymentIntents.create({
      amount: amount * 100,
      currency: 'php',
      automatic_payment_methods: { enabled: true },
      metadata: { project: 'KapItBangon', donation_amount_php: String(amount) }
    });

    res.json({ clientSecret: paymentIntent.client_secret });
  } catch (error) {
    console.error('PaymentIntent error:', error);
    res.status(500).json({ error: 'We could not start your donation. Please try again.' });
  }
});

app.listen(port, () => {
  console.log(`KapItBangon payment server running at http://localhost:${port}`);
  if (!smtpConfigured) console.log('Email is not configured. Add SMTP_HOST, SMTP_USER and SMTP_PASS to .env to enable the contact form.');
  else createTransporter().then((tr) => tr.verify()).then(
    () => console.log('Email is ready: contact form messages will be sent to ' + (process.env.CONTACT_TO || process.env.SMTP_USER)),
    (error) => console.log('Email login FAILED: ' + explainMailError(error))
  );
  if (!stripe) console.log('Stripe is not configured. Copy .env.example to .env and add your Stripe test secret key.');
});
