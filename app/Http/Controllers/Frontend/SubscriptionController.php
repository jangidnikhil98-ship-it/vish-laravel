<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Stripe\Checkout\Session;
use Stripe;
use Illuminate\Support\Facades\Auth;
use Stripe\Customer;
use App\Models\SubscriptionHistory;
use App\Models\User;
use Carbon\Carbon;
use App\Services\XeroService;
use Stripe\Price;

use App\Notifications\SubscriptionConfirmation;

use Illuminate\Support\Facades\Notification;

class SubscriptionController extends Controller
{
    private $stripe;
    protected $subscriptionInvoice;
    public function __construct(XeroService $subscriptionInvoice)
    {
        $this->subscriptionInvoice = $subscriptionInvoice;
        $this->stripe = config('stripe.api_keys.secret_key');
    }

    public function paymentPage()
    {
        try {
            Stripe\Stripe::setApiKey(env('STRIPE_SECRET_KEY'));
            $plans = [
                'buyerPlanStarterMonthly' => config('stripe.BuyerPlan.starter_monthly_plan_key'),
                'buyerPlanStarterYearly' => config('stripe.BuyerPlan.starter_yearly_plan_key'),
                'supplierStarterMonthly' => config('stripe.SupplierPlan.starter_monthly_plan_key'),
                'supplierStarterYearly' => config('stripe.SupplierPlan.starter_yearly_plan_key'),
                'supplierAcceleratorMonthly' => config('stripe.SupplierPlan.accelerator_monthly_plan_key'),
                'supplierAcceleratorYearly' => config('stripe.SupplierPlan.accelerator_yearly_plan_key'),
            ];
            $prices = [];
            foreach ($plans as $key => $priceId) {
                if (!empty($priceId)) {
                    $price = Price::retrieve($priceId);
                    $prices[$key] = [
                        'amount' => $price->unit_amount / 100,
                    ];
                }
            }

            return view('frontend.subscription.subscription', compact('prices'));
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function makePayment(Request $request)
    {
        try {
            if ($request->ajax()) {
                $name = Auth::user()->first_name . ' ' . Auth::user()->last_name;
                $planType = $request->planType;
                $planName = $request->planName;
                $checkout_session = $this->createCheckoutSession(Auth::user()->email, $name, $planType, $planName);

                $payment = new SubscriptionHistory([
                    'user_id' => Auth::user()->id,
                    'customer_session_id' => $checkout_session->id,
                    'user_id' => Auth::user()->id,
                ]);
                $payment->save();

                return response()->json([
                    'status' => 'success',
                    'redirect_url' => $checkout_session->url
                ]);
            }
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid request type.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ]);
        }
    }


    protected function createCheckoutSession($email, $name, $planType, $planName)
    {
        $secretkey = env('STRIPE_SECRET_KEY');
        Stripe\Stripe::setApiKey($secretkey);
        $customerId = $this->createStripeCustomer($email, $name);
        if ($planType === 'buyerMonthlyPlan') {
            $priceKey = config('stripe.BuyerPlan.starter_monthly_plan_key');
        } elseif ($planType === 'buyerYearlyPlan') {
            $priceKey = config('stripe.BuyerPlan.starter_yearly_plan_key');
        } elseif ($planType === 'supplerMonthlyStarterPlan') {
            $priceKey = config('stripe.SupplierPlan.starter_monthly_plan_key');
        } elseif ($planType === 'supplercircularAcceleratorMonthlyPlan') {
            $priceKey = config('stripe.SupplierPlan.accelerator_monthly_plan_key');
        } elseif ($planType === 'supplerYearlyStarterPlan') {
            $priceKey = config('stripe.SupplierPlan.starter_yearly_plan_key');
        } elseif ($planType === 'supplercircularAcceleratorYearlyPlan') {
            $priceKey = config('stripe.SupplierPlan.accelerator_yearly_plan_key');
        }
        $session = Session::create([
            'payment_method_types' => ['card'],
            'customer' => $customerId,
            'line_items' => [[
                'price' => $priceKey,
                'quantity' => 1
            ]],
            'mode' => 'subscription',
            'success_url' => env('APP_URL') . 'success?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => env('APP_URL') . 'user/plan-list',
            'metadata' => [
                'planName' => $planName
            ]
        ]);

        return $session;
    }


    public function success(Request $request)
    {
        try {
            $sessionId = $request->query('session_id');
            if (!$sessionId) {
                throw new \Exception('Session ID is missing from the request.');
            }
            Stripe\Stripe::setApiKey($this->stripe);
            $checkout_session = \Stripe\Checkout\Session::retrieve($sessionId);


            // Retrieve plan name from metadata
            $planName = $checkout_session->metadata->planName ?? 'Unknown Plan';

            User::where('id', Auth::user()->id)->update([
                'subscription_name' => $planName,
            ]);


            $return_url = env('APP_URL') . 'return-url';
            $billingSession = \Stripe\BillingPortal\Session::create([
                'customer' => $checkout_session->customer,
                'return_url' => $return_url,
            ]);
            $subscriptionId = $checkout_session->subscription;
            $stripeSubscription = \Stripe\Subscription::retrieve($subscriptionId);
            $amount = $stripeSubscription->items->data[0]->price->unit_amount / 100;
            $currentPeriodEndDate = Carbon::createFromTimestamp($stripeSubscription->current_period_end);
            $subscriptionType = $stripeSubscription->items->data[0]->price->recurring->interval;

            $subscriptionHistory = SubscriptionHistory::updateOrCreate(
                ['customer_session_id' => $checkout_session->id],
                [
                    'plan_name' => $planName,
                    'amount' => $amount,
                    'payment_status' => 'succeeded',
                    'customer_session_id' => $billingSession->customer,
                    'subscription_ID' => $checkout_session->subscription,
                    'payment_method' => 'card',
                    'expire_date' => $currentPeriodEndDate,
                    'next_payment_date' => $currentPeriodEndDate
                ]
            );

            User::where('id', Auth::user()->id)->update([
                'subscription_type' =>  $subscriptionType,
                'current_subscription_id' => $subscriptionHistory->id,
            ]);

            // User::where('id', $userId)->update(['plan_status' => 1]);
            // $user = User::find($userId);
            // $user->notify(new PaymentEssentialEmailNotification($emailData));
 
            // Create the invoice
            // $this->subscriptionInvoice->createInvoice($invoiceData);

            if (Auth::user()->role === 'supplier' || Auth::user()->role === 'both') {
                return redirect()->route('frontend.supplier.home')->with('message', 'Payment successful! You can now access the dashboard.');
            } elseif (Auth::user()->role === 'buyer') {
                return redirect()->route('frontend.buyer.home')->with('message', 'Payment successful! You can now access the dashboard.');
            }
        } catch (\Exception $e) {
            // dd($e->getMessage());
            \Log::error('Error in successPageLog: ' . $e->getMessage());
        }
    }

    protected function createStripeCustomer($email, $name)
    {
        $secretkey = env('STRIPE_SECRET_KEY');
        Stripe\Stripe::setApiKey($secretkey);
        $customer = Customer::create([
            'email' => $email,
            'name' => $name,
        ]);
        return $customer->id;
    }

    public function thankyou()
    {
        return view('frontend.payment.thank_you');
    }

    public function SubscriptionConfirmation($data)
    {
        Notification::route('mail', $data['email'])
            ->notify(new SubscriptionConfirmation($data));
    }
}
