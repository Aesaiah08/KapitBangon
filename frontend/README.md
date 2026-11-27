# KapItBangon — updated React website

A responsive portfolio-style community project website based on the visual reference supplied by Aesaiah. Includes Home, About Me (with the supplied portrait), What I Do, project information, technology cards, and a Stripe Payment Element donation flow.

## Requirements
- Node.js 20.19+ or 22.12+ (Vite 8 requirement)
- A Stripe account with test API keys for test payments

## 1. Install dependencies

```bash
npm install
```

## 2. Configure Stripe test keys

1. Copy `.env.example` to a new file named `.env` in this project folder.
2. Open `.env` and replace `sk_test_replace_me` with your Stripe **test secret key** (`sk_test_...`).
3. Create a file named `.env.local` in the project root and add your Stripe **test publishable key**:

```env
VITE_STRIPE_PUBLISHABLE_KEY=pk_test_replace_me
```

Never put the secret key in `.env.local`, any `VITE_` variable, or frontend source code. Never commit `.env` files.

## 3. Run the website and payment server

Open two Command Prompt windows in this project folder.

**Terminal 1 — payment backend:**

```bash
npm run server
```

**Terminal 2 — React website:**

```bash
npm run dev
```

Open the local URL printed by Vite (usually http://localhost:5173).

## Donation flow

- Donors select a preset amount or enter a custom amount from ₱100 to ₱100,000.
- The Express backend creates a PaymentIntent in PHP.
- Stripe.js and `@stripe/react-stripe-js` render Stripe's Payment Element and confirm the payment.
- The project uses test keys until you intentionally configure live keys.

For a basic Stripe test card, use `4242 4242 4242 4242`, any future expiry date, any CVC, and any postal code, when the Stripe test dashboard/payment method supports card testing.

## Before accepting real donations

This is a student-project starter integration, not a production donation platform. Before going live, configure live keys securely, deploy the backend over HTTPS, add Stripe webhooks to verify payment events server-side, add donor receipts and privacy/terms information, and review Stripe account/currency/payment-method availability for your country. Do not treat the browser's success screen as accounting proof; reconcile donations using verified Stripe events/dashboard records.

## Notes

- The About Me portrait is the image supplied with the project materials.
- The contact/donation content is a project presentation and does not claim registered-charity status.
- `npm run build` creates the production frontend bundle in `dist/`.

## Contact form (email)

The Contact section sends messages to your inbox through the Express server using SMTP (nodemailer).

1. Run `npm install` (this adds `nodemailer`).
2. Add the SMTP lines from `.env.example` to your `.env` file. For Gmail, turn on 2-Step Verification and create an **App Password** at https://myaccount.google.com/apppasswords, then use it as `SMTP_PASS`.
3. Change the public email address shown on the site in `src/data/contact.json`.
4. Restart `npm run server`. Check http://localhost:4242/api/health — `emailConfigured` should be `true`.

If email is not configured, the form shows a friendly error and the visitor can still use the `mailto:` link.

### Test the email quickly

After filling in `.env`, run `npm run test-email`. It logs in to your mail server and sends one test email to `CONTACT_TO`, and prints the exact problem if it fails. When `npm run server` starts it also prints `Email is ready` or `Email login FAILED: ...`.
