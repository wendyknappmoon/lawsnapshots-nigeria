<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\Checkout\Session;
use Modules\Setting\Entities\SubscriptionPlan;
use App\Models\Subscription;
use Stripe\Checkout\Session as StripeSession;
use Stripe\Invoice as StripeInvoice;
use Illuminate\Support\Facades\Auth;
use App\Mail\SubscriptionPurchasedMail;
use Illuminate\Support\Facades\Mail;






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

    // public function success(Request $request)
    // {
    //     Stripe::setApiKey(config('services.stripe.secret'));

    //     $sessionId = $request->get('session_id');
    //     $session = StripeSession::retrieve($sessionId);

    //     // \Log::info('Stripe session retrieved', $session->toArray());

    //     if ($session->payment_status === 'paid') {
    //         $user = auth('webuser')->user();
    //         // or get by email from $session->customer_details['email']

    //         // Save subscription or transaction
    //         // Subscription::create([
    //         //     'user_id' => $user->id,
    //         //     'stripe_session_id' => $session->id,
    //         //     'amount_paid' => $session->amount_total / 100,
    //         //     'currency' => $session->currency,
    //         //     'status' => 'active',
    //         //     'starts_at' => now(),
    //         //     'ends_at' => now()->addMonth(),
    //         //     'stripe_payment_status' => $session->payment_status,
    //         //     'stripe_session_id' => $session->payment_intent,
    //         // ]);

    //         $subscription = Subscription::where('stripe_session_id', $sessionId)->first();
    //         // dd($sessionId, $session, $user->id);

    //         if ($subscription) {
    //             $subscription->update([
    //                 'user_id' => $user->id,
    //                 'stripe_session_id' => $session->id,
    //                 'amount_paid' => $session->amount_total / 100,
    //                 'payment_status' => 'paid',
    //                 'status' => 'active',
    //                 'starts_at' => now(),
    //                 'ends_at' => now()->addMonth(),
    //                 'stripe_payment_status' => $session->payment_status,
    //             ]);
    //         }

    //         $invoiceUrl = $invoice->hosted_invoice_url ?? null;

    //         Mail::to($user->email)->send(new SubscriptionPurchasedMail($user, $plan, $invoiceUrl));

    //         return view('stripe.success', compact('session'));
    //     }
    //     return redirect()->route('stripe.cancel')->with('error', 'Payment not successful');
    // }
    public function success(Request $request)
    {
        Stripe::setApiKey(config('services.stripe.secret'));

        $sessionId = $request->get('session_id');
        $session   = StripeSession::retrieve($sessionId);

        if ($session->payment_status === 'paid') {
            $user = auth('webuser')->user();

            // Get your saved subscription record
            $subscription = Subscription::where('stripe_session_id', $sessionId)->first();

            if ($subscription) {
                $subscription->update([
                    'user_id'              => $user->id,
                    'stripe_session_id'    => $session->id,
                    'amount_paid'          => $session->amount_total / 100,
                    'currency'             => $session->currency,
                    'payment_status'       => 'paid',
                    'status'               => 'active',
                    'starts_at'            => now(),
                    'ends_at'              => now()->addMonth(),
                    'stripe_payment_status' => $session->payment_status,
                ]);
            }

            // Get the plan (you probably have relation or saved plan_id)
            $plan = SubscriptionPlan::find($subscription->plan_id ?? null);

            // Try to retrieve invoice from Stripe (only for recurring subs)
            $invoiceUrl = null;
            if (!empty($session->invoice)) {
                $invoice   = StripeInvoice::retrieve($session->invoice);
                $invoiceUrl = $invoice->hosted_invoice_url ?? null;
            }

            // Send confirmation email with attached PDF invoice
            Mail::to($user->email)->send(new SubscriptionPurchasedMail($user, $plan, $session->amount_total / 100));


            return view('stripe.success', compact('session'));
        }

        return redirect()->route('stripe.cancel')
            ->with('error', 'Payment not successful');
    }


    public function cancel()
    {
        return view('stripe.cancel');
    }
    public function subscribe($planId)
    {

        $plan = SubscriptionPlan::findOrFail($planId);

        if ($plan->plan_type !== 'free') {
            return redirect()->back()->with('error', 'This plan requires payment.');
        }
        $user = Auth::guard('webuser')->user();
        if (!$user) {
            return redirect()->back()->with('error', 'Please login to subscribe.');
        }
        Subscription::where('user_id', $user->id)
            ->where('payment_status', 1) // 1 = active
            ->update(['payment_status' => 0]); // deactivate old

        Subscription::create([
            'user_id'               => $user->id,
            'plan_id'               => $plan->id,
            'amount_paid'           => 0.00,
            'payment_status'        => 1, // 1 = active
            'stripe_payment_status' => 'paid', // distinguish free plan
            'subscription_date'     => now(),
            'starts'                => now(),
            'ends'                  => now()->addYear(), // free plan valid for 1 year
            'created_by'            => $user->id,
        ]);
        Mail::to($user->email)->send(new SubscriptionPurchasedMail($user, $plan, 0.00));


        // return redirect()->route('subscription.plan')
        //     ->with('success', 'You have successfully subscribed to the free plan.');
        return view('stripe.success')->with('success', 'You have successfully subscribed to the free plan.');
    }
}
