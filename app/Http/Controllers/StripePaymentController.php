<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\Checkout\Session;
use Modules\Setting\Entities\SubscriptionPlan;
use App\Models\Subscription;
use Stripe\Checkout\Session as StripeSession;
use auth;





class StripePaymentController extends Controller
{
    public function checkout(Request $request)
    {
        $plan = SubscriptionPlan::findOrFail($request->plan_id);


        Stripe::setApiKey(config('services.stripe.secret'));

        $session = Session::create([
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency' => 'INR',
                    'unit_amount' => $plan->price * 100,
                    'product_data' => [
                        'name' => $plan->title,
                    ],
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',
            'success_url' => route('stripe.success', [], true) . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('stripe.cancel'),
        ]);


        // Store subscription with pending status
        Subscription::create([
            'user_id' => auth()->id(),
            'plan_id' => $plan->id,
            'amount_paid' => $plan->price,
            'payment_status' => 'pending',
            'stripe_session_id' => $session->id,
        ]);

        return redirect($session->url);
    }

    public function success(Request $request)
    {
        Stripe::setApiKey(config('services.stripe.secret'));

        $sessionId = $request->get('session_id');
        $session = StripeSession::retrieve($sessionId);

        \Log::info('Stripe session retrieved', $session->toArray());

        if ($session->payment_status === 'paid') {
            $user = auth('webuser')->user();
            // or get by email from $session->customer_details['email']

            // Save subscription or transaction
            // Subscription::create([
            //     'user_id' => $user->id,
            //     'stripe_session_id' => $session->id,
            //     'amount_paid' => $session->amount_total / 100,
            //     'currency' => $session->currency,
            //     'status' => 'active',
            //     'starts_at' => now(),
            //     'ends_at' => now()->addMonth(),
            //     'stripe_payment_status' => $session->payment_status,
            //     'stripe_session_id' => $session->payment_intent,
            // ]);

            $subscription = Subscription::where('stripe_session_id', $sessionId)->first();
            // dd($sessionId, $session, $user->id);

            if ($subscription) {
                $subscription->update([
                    'user_id' => $user->id,
                    'stripe_session_id' => $session->id,
                    'amount_paid' => $session->amount_total / 100,
                    'payment_status' => 'paid',
                    'status' => 'active',
                    'starts_at' => now(),
                    'ends_at' => now()->addMonth(),
                    'stripe_payment_status' => $session->payment_status,
                ]);
            }



            return view('stripe.success', compact('session'));
        }
        return redirect()->route('stripe.cancel')->with('error', 'Payment not successful');
    }


    public function cancel()
    {
        return view('stripe.cancel');
    }
}
