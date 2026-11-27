// Usage: npm run test-email   -> sends one test email using the settings in .env
import { smtpConfigured, createTransporter, explainMailError } from './mailer.js';

if (!smtpConfigured) {
  console.error('\n✗ Email is not configured. Add SMTP_HOST, SMTP_USER and SMTP_PASS to your .env file (see .env.example).\n');
  process.exit(1);
}
const to = process.env.CONTACT_TO || process.env.SMTP_USER;
try {
  const transporter = await createTransporter();
  await transporter.verify();
  console.log('✓ Logged in to the mail server.');
  await transporter.sendMail({
    from: process.env.CONTACT_FROM || `KapItBangon Website <${process.env.SMTP_USER}>`,
    to,
    subject: 'KapItBangon test email',
    text: 'If you can read this, the KapItBangon contact form email is working. 🎉'
  });
  console.log(`✓ Test email sent to ${to}. Check your inbox (and spam folder).`);
} catch (error) {
  console.error('\n✗ Could not send the test email.\n  ' + explainMailError(error) + '\n');
  process.exit(1);
}
