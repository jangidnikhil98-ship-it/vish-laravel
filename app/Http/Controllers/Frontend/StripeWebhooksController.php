<?php
namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Stripe\Webhook;
use Stripe\Stripe;
use App\Models\SubscriptionHistory;
use Carbon\Carbon;

class StripeWebhooksController extends Controller
{
    private $stripe;

    public function __construct()
    {
        // Initialize Stripe API key from configuration
        $this->stripe = Stripe::setApiKey(config('stripe.api_keys.secret_key'));
    }

    public function handleWebhook(Request $request)
    {
        $endpointSecret = env('STRIPE_WEBHOOK_SECRET');
        $payload = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');

        try {
            // Verify the webhook signature using the secret
            $event = Webhook::constructEvent(
                $payload,
                $sigHeader,
                $endpointSecret
            );

            // Handle the event
            switch ($event->type) {
                case 'checkout.session.completed':
                    $session = $event->data->object;
                    $this->handleCheckoutSessionCompleted($session);
                    break;

                case 'payment_intent.succeeded':
                    $paymentIntent = $event->data->object;
                    $this->handlePaymentIntentSucceeded($paymentIntent);
                    break;

                case 'payment_intent.failed':
                    $paymentIntent = $event->data->object;
                    $this->handlePaymentIntentFailed($paymentIntent);
                    break;

                case 'invoice.payment_succeeded':
                    $invoice = $event->data->object;
                    $this->handleInvoicePaymentSucceeded($invoice);
                    break;

                case 'invoice.payment_failed':
                    $invoice = $event->data->object;
                    $this->handleInvoicePaymentFailed($invoice);
                    break;

                default:
                    Log::info('Unhandled event type: ' . $event->type);
                    break;
            }

            return response()->json(['message' => 'Webhook handled'], 200);
        } catch (\UnexpectedValueException $e) {
            // Invalid payload
            return response()->json(['error' => 'Invalid payload'], 400);
        } catch (\Stripe\Exception\SignatureVerificationException $e) {
            // Invalid signature
            return response()->json(['error' => 'Invalid signature'], 400);
        }
    }

    // Handle the checkout session completed event
    protected function handleCheckoutSessionCompleted($session)
    {
        $userId = $session->customer;
        $amount = $session->amount_total / 100; // Stripe amount is in cents, convert to dollars
        $paymentStatus = $session->payment_status;
        $subscriptionId = $session->subscription;
        $paymentMethod = $session->payment_method_types[0] ?? 'N/A'; // Default if no method found
        $expireDate = Carbon::createFromTimestamp($session->expires_at)->toDateString();
        $nextPaymentDate = Carbon::createFromTimestamp($session->next_payment_attempt)->toDateString();

        Log::info('Checkout session completed: ' . $session->id);

        SubscriptionHistory::updateOrCreate(
            ['subscription_ID' => $subscriptionId],
            [
                'user_id' => $userId,
                'amount' => $amount,
                'payment_method' => $paymentMethod,
                'payment_status' => $paymentStatus,
                'expire_date' => $expireDate,
                'next_payment_date' => $nextPaymentDate,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }

    // Handle payment intent success event
    protected function handlePaymentIntentSucceeded($paymentIntent)
    {
        $paymentStatus = $paymentIntent->status;
        $subscriptionId = $paymentIntent->metadata->subscription_id;

        Log::info('Payment intent succeeded: ' . $paymentIntent->id);

        SubscriptionHistory::updateOrCreate(
            ['subscription_ID' => $subscriptionId],
            [
                'payment_status' => $paymentStatus,
                'updated_at' => now(),
            ]
        );
    }

    // Handle payment intent failure event
    protected function handlePaymentIntentFailed($paymentIntent)
    {
        $paymentStatus = $paymentIntent->status;
        $subscriptionId = $paymentIntent->metadata->subscription_id;

        Log::info('Payment intent failed: ' . $paymentIntent->id);

        // Update the payment record in the database for a failed payment
        SubscriptionHistory::updateOrCreate(
            ['subscription_ID' => $subscriptionId],
            [
                'payment_status' => $paymentStatus,
                'updated_at' => now(),
            ]
        );
    }

    // Handle invoice payment succeeded event
    protected function handleInvoicePaymentSucceeded($invoice)
    {
        $subscriptionId = $invoice->subscription;
        $amount = $invoice->amount_paid / 100; // Stripe amount is in cents, convert to dollars
        $paymentStatus = $invoice->payment_intent->status;
        $userId = $invoice->customer;
        $expireDate = Carbon::createFromTimestamp($invoice->due_date)->toDateString();

        Log::info('Invoice payment succeeded: ' . $invoice->id);

        SubscriptionHistory::updateOrCreate(
            ['subscription_ID' => $subscriptionId],
            [
                'user_id' => $userId,
                'amount' => $amount,
                'payment_status' => $paymentStatus,
                'expire_date' => $expireDate,
                'updated_at' => now(),
            ]
        );
    }

    // Handle invoice payment failed event
    protected function handleInvoicePaymentFailed($invoice)
    {
        $paymentStatus = 'failed';
        $subscriptionId = $invoice->subscription;

        Log::info('Invoice payment failed: ' . $invoice->id);

        // Update the payment record in the database for a failed invoice payment
        SubscriptionHistory::updateOrCreate(
            ['subscription_ID' => $subscriptionId],
            [
                'payment_status' => $paymentStatus,
                'updated_at' => now(),
            ]
        );
    }
}