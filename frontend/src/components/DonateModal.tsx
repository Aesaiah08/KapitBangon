import { useMemo, useState } from 'react';
import { Elements, PaymentElement, useElements, useStripe } from '@stripe/react-stripe-js';
import { loadStripe } from '@stripe/stripe-js';
import { cmsService } from '../services/cmsService';

const stripePromise = loadStripe(import.meta.env.VITE_STRIPE_PUBLISHABLE_KEY || '');

type PaymentProps = { amount: number; onClose: () => void };

function CheckoutForm({ amount, onClose }: PaymentProps) {
  const stripe = useStripe();
  const elements = useElements();
  const [busy, setBusy] = useState(false);
  const [error, setError] = useState('');
  const [complete, setComplete] = useState(false);

  const submit = async (event: React.FormEvent) => {
    event.preventDefault();
    if (!stripe || !elements) return;
    setBusy(true);
    setError('');
    const result = await stripe.confirmPayment({
      elements,
      confirmParams: { return_url: `${window.location.origin}/?donation=complete` },
      redirect: 'if_required'
    });
    if (result.error) {
      setError(result.error.message || 'Your payment could not be completed.');
      setBusy(false);
    } else if (result.paymentIntent?.status === 'succeeded') {
      setComplete(true);
      setBusy(false);
    } else {
      setError('Your payment is processing. Please check your payment status before trying again.');
      setBusy(false);
    }
  };

  if (complete) return (
    <div className="payment-success">
      <div className="success-icon">✓</div>
      <span className="eyebrow">THANK YOU</span>
      <h3>Your kindness helps communities rise.</h3>
      <p>Your test donation of ₱{amount.toLocaleString('en-PH')} was successful.</p>
      <button className="button button-red full" onClick={onClose}>Back to website</button>
    </div>
  );

  return (
    <form className="payment-form" onSubmit={submit}>
      <div className="payment-summary">
        <span>Your donation</span>
        <strong>₱{amount.toLocaleString('en-PH')}</strong>
      </div>
      <PaymentElement options={{ layout: 'tabs' }} />
      {error && <p className="form-error" role="alert">{error}</p>}
      <button className="button button-red full" disabled={!stripe || busy}>
        {busy ? 'Processing…' : `Donate ₱${amount.toLocaleString('en-PH')}`}
      </button>
      <small className="secure-note">
        Secure payment powered by Stripe. This site is currently configured for test mode until you add your live Stripe keys.
      </small>
    </form>
  );
}

type DonateModalProps = { open: boolean; onClose: () => void };

function DonateModal({ open, onClose }: DonateModalProps) {
  const [amount, setAmount] = useState(500);
  const [customAmount, setCustomAmount] = useState('');
  const [clientSecret, setClientSecret] = useState('');
  const [loadingIntent, setLoadingIntent] = useState(false);
  const [paymentError, setPaymentError] = useState('');

  const donationAmount = customAmount.trim() ? Number(customAmount) : amount;
  const appearance = useMemo(() => ({
    theme: 'stripe' as const,
    variables: {
      colorPrimary: '#e5483a',
      colorBackground: '#fffcf5',
      colorText: '#1a2d57',
      borderRadius: '2px',
      fontFamily: 'DM Sans, sans-serif'
    }
  }), []);

  const startDonation = async () => {
    setPaymentError('');
    if (!Number.isInteger(donationAmount) || donationAmount < 100 || donationAmount > 100000) {
      setPaymentError('Please enter a whole-number amount from ₱100 to ₱100,000.');
      return;
    }
    setLoadingIntent(true);
    try {
      const data = await cmsService.createPaymentIntent(donationAmount);
      setClientSecret(data.clientSecret);
    } catch (err: any) {
      const msg = err.response?.data?.error || err.message || 'Unable to start payment.';
      setPaymentError(msg);
    } finally {
      setLoadingIntent(false);
    }
  };

  const closeDonate = () => {
    setClientSecret('');
    setPaymentError('');
    setCustomAmount('');
    setAmount(500);
    onClose();
  };

  if (!open) return null;

  return (
    <div className="modal-backdrop" role="presentation" onMouseDown={(e) => { if (e.target === e.currentTarget) closeDonate(); }}>
      <section className="donation-modal" role="dialog" aria-modal="true" aria-labelledby="donate-title">
        <button className="modal-close" onClick={closeDonate} aria-label="Close donation dialog">×</button>
        {!clientSecret ? (
          <>
            <div className="section-label">A LITTLE CAN GO A LONG WAY</div>
            <h2 id="donate-title">Help hope <em>rise.</em></h2>
            <p className="modal-intro">Choose a donation amount. Your support helps this project share its mission and build community connections.</p>
            <div className="amount-options">
              {[100, 250, 500, 1000].map((value) => (
                <button
                  key={value}
                  className={amount === value && !customAmount ? 'amount active' : 'amount'}
                  onClick={() => { setAmount(value); setCustomAmount(''); }}
                >
                  ₱{value.toLocaleString('en-PH')}
                </button>
              ))}
            </div>
            <label className="custom-label">
              Or enter another amount (PHP)
              <input
                type="number"
                min="100"
                max="100000"
                step="1"
                placeholder="e.g. 750"
                value={customAmount}
                onChange={(e) => setCustomAmount(e.target.value)}
              />
            </label>
            {paymentError && <p className="form-error" role="alert">{paymentError}</p>}
            <button className="button button-red full" onClick={startDonation} disabled={loadingIntent}>
              {loadingIntent ? 'Preparing secure checkout…' : 'Continue to payment ↗'}
            </button>
            <small className="secure-note">Payments are processed securely by Stripe. Minimum donation ₱100.</small>
          </>
        ) : (
          <>
            <div className="section-label">SECURE CHECKOUT</div>
            <h2 id="donate-title">Complete your <em>donation.</em></h2>
            <Elements stripe={stripePromise} options={{ clientSecret, appearance }}>
              <CheckoutForm amount={donationAmount} onClose={closeDonate} />
            </Elements>
          </>
        )}
      </section>
    </div>
  );
}

export default DonateModal;
