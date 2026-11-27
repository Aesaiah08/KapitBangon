import 'dotenv/config';

export const smtpConfigured = Boolean(process.env.SMTP_HOST && process.env.SMTP_USER && process.env.SMTP_PASS);

// Google shows App Passwords as "abcd efgh ijkl mnop" - the spaces must be removed.
const smtpPass = () => {
  const pass = process.env.SMTP_PASS || '';
  return /gmail|googlemail/i.test(process.env.SMTP_HOST || '') ? pass.replace(/\s+/g, '') : pass.trim();
};

export async function createTransporter() {
  const { default: nodemailer } = await import('nodemailer');
  const port = Number(process.env.SMTP_PORT || 587);
  return nodemailer.createTransport({
    host: (process.env.SMTP_HOST || '').trim(),
    port,
    secure: port === 465,
    auth: { user: (process.env.SMTP_USER || '').trim(), pass: smtpPass() },
    connectionTimeout: 15000,
    greetingTimeout: 15000,
    socketTimeout: 20000
  });
}

export function explainMailError(error) {
  const code = error?.code || '';
  const text = String(error?.message || error);
  if (code === 'EAUTH' || /535|Username and Password not accepted|Invalid login/i.test(text)) {
    return 'The email provider rejected the login. For Gmail: turn on 2-Step Verification, create an App Password at https://myaccount.google.com/apppasswords and put it in SMTP_PASS (your normal Gmail password will NOT work).';
  }
  if (['ECONNECTION', 'ETIMEDOUT', 'ESOCKET', 'ENOTFOUND', 'ECONNREFUSED'].includes(code)) {
    return `Could not reach the mail server (${code}). Check SMTP_HOST / SMTP_PORT and your internet connection.`;
  }
  return text;
}
