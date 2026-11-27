<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ContactRequest;
use App\Models\Setting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Stripe\StripeClient;

class SiteIntegrationController extends Controller
{
    public function health(): JsonResponse
    {
        $stripeKey = (string) env('STRIPE_SECRET_KEY', '');
        $stripeReady = $stripeKey !== '' && $stripeKey !== 'sk_test_replace_me';
        $mailReady = env('MAIL_MAILER', 'log') !== 'log' && ! empty(env('MAIL_HOST'));

        return response()->json([
            'ok' => true,
            'stripeConfigured' => $stripeReady,
            'emailConfigured' => $mailReady,
        ]);
    }

    public function contact(ContactRequest $request): JsonResponse
    {
        $data = $request->validated();

        if (! empty($data['website'])) {
            return response()->json(['ok' => true]);
        }

        $rateKey = 'contact:'.$request->ip();
        if (RateLimiter::tooManyAttempts($rateKey, 5)) {
            return response()->json(['error' => 'Too many messages. Please try again later.'], 429);
        }
        RateLimiter::hit($rateKey, 3600);

        $recipient = Setting::query()->where('key', 'contact_email')->value('value')
            ?: env('CONTACT_TO', env('MAIL_FROM_ADDRESS', 'mariondatu81@gmail.com'));

        $cleanName = preg_replace('/[\r\n]+/', ' ', trim($data['name']));
        $cleanEmail = preg_replace('/[\r\n]+/', ' ', trim($data['email']));
        $body = "Name: {$cleanName}\nEmail: {$cleanEmail}\n\n".trim($data['message'])."\n";

        try {
            Mail::raw($body, function ($message) use ($recipient, $cleanName, $cleanEmail) {
                $message->to($recipient)
                    ->replyTo($cleanEmail, $cleanName)
                    ->subject("KapItBangon message from {$cleanName}");
            });

            return response()->json(['ok' => true]);
        } catch (\Throwable $e) {
            report($e);

            return response()->json([
                'error' => 'We could not send your message right now. Please try again, or email us directly.',
            ], 500);
        }
    }

    public function createPaymentIntent(Request $request): JsonResponse
    {
        $stripeKey = (string) env('STRIPE_SECRET_KEY', '');
        if ($stripeKey === '' || $stripeKey === 'sk_test_replace_me') {
            return response()->json([
                'error' => 'Stripe is not configured yet. Add your test secret key to the backend .env file.',
            ], 503);
        }

        $amount = $request->input('amount');
        if (! is_numeric($amount) || (int) $amount != $amount || (int) $amount < 100 || (int) $amount > 100000) {
            return response()->json([
                'error' => 'Enter a donation between ₱100 and ₱100,000.',
            ], 400);
        }

        try {
            $stripe = new StripeClient($stripeKey);
            $intent = $stripe->paymentIntents->create([
                'amount' => ((int) $amount) * 100,
                'currency' => 'php',
                'automatic_payment_methods' => ['enabled' => true],
                'metadata' => [
                    'project' => 'KapItBangon',
                    'donation_amount_php' => (string) ((int) $amount),
                ],
            ]);

            return response()->json(['clientSecret' => $intent->client_secret]);
        } catch (\Throwable $e) {
            report($e);

            return response()->json([
                'error' => 'We could not start your donation. Please try again.',
            ], 500);
        }
    }
}
