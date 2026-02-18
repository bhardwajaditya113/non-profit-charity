<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\RecurringDonation;
use App\Models\Cause;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RecurringDonationController extends Controller
{
    /**
     * Show recurring donation setup page
     */
    public function create(Request $request)
    {
        $causes = Cause::where('status', 1)->get();
        $selectedCause = null;
        
        if ($request->filled('cause_id')) {
            $selectedCause = Cause::find($request->cause_id);
        }

        $intervals = [
            'monthly' => 'Monthly',
            'quarterly' => 'Quarterly',
            'yearly' => 'Yearly',
        ];

        $suggestedAmounts = [
            'monthly' => [500, 1000, 2000, 5000],
            'quarterly' => [1500, 3000, 6000, 15000],
            'yearly' => [6000, 12000, 24000, 60000],
        ];

        return view('front.recurring.create', compact('causes', 'selectedCause', 'intervals', 'suggestedAmounts'));
    }

    /**
     * Store recurring donation subscription
     */
    public function store(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:100',
            'interval' => 'required|in:weekly,monthly,quarterly,yearly',
            'cause_id' => 'nullable|exists:causes,id',
            'payment_method' => 'required|in:stripe,paypal',
        ]);

        // For now, create the subscription record
        // In production, integrate with Stripe/PayPal subscription APIs
        
        $donatableType = 'general';
        $donatableId = null;
        
        if ($request->filled('cause_id')) {
            $donatableType = 'App\\Models\\Cause';
            $donatableId = $request->cause_id;
        }

        if ($request->payment_method === 'stripe') {
            return $this->createStripeSubscription($request, $donatableType, $donatableId);
        }

        return $this->createPayPalSubscription($request, $donatableType, $donatableId);
    }

    /**
     * Create Stripe subscription
     */
    protected function createStripeSubscription(Request $request, $donatableType, $donatableId)
    {
        \Stripe\Stripe::setApiKey(config('stripe.stripe_secret'));

        try {
            // Create or get customer
            $customer = \Stripe\Customer::create([
                'email' => Auth::user()->email,
                'name' => Auth::user()->name,
                'source' => $request->stripeToken,
            ]);

            // Create price for recurring
            $intervalMap = [
                'weekly' => ['interval' => 'week', 'interval_count' => 1],
                'monthly' => ['interval' => 'month', 'interval_count' => 1],
                'quarterly' => ['interval' => 'month', 'interval_count' => 3],
                'yearly' => ['interval' => 'year', 'interval_count' => 1],
            ];

            $price = \Stripe\Price::create([
                'unit_amount' => $request->amount * 100,
                'currency' => 'inr',
                'recurring' => $intervalMap[$request->interval],
                'product_data' => [
                    'name' => 'Recurring Donation',
                ],
            ]);

            // Create subscription
            $subscription = \Stripe\Subscription::create([
                'customer' => $customer->id,
                'items' => [
                    ['price' => $price->id],
                ],
            ]);

            // Save to database
            $recurringDonation = RecurringDonation::create([
                'user_id' => Auth::id(),
                'donatable_type' => $donatableType,
                'donatable_id' => $donatableId,
                'amount' => $request->amount,
                'currency' => 'INR',
                'interval' => $request->interval,
                'payment_method' => 'stripe',
                'subscription_id' => $subscription->id,
                'customer_id' => $customer->id,
                'status' => 'active',
                'next_billing_date' => now()->addMonth(),
            ]);

            return redirect()->route('user.recurring-donations')
                ->with('success', 'Your recurring donation has been set up successfully!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to setup recurring donation: ' . $e->getMessage());
        }
    }

    /**
     * Create PayPal subscription
     */
    protected function createPayPalSubscription(Request $request, $donatableType, $donatableId)
    {
        // PayPal subscription implementation
        // This requires PayPal Billing Agreements setup
        
        return redirect()->back()
            ->with('error', 'PayPal recurring donations coming soon!');
    }

    /**
     * User's recurring donations list
     */
    public function myRecurringDonations()
    {
        $recurringDonations = RecurringDonation::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('front.recurring.index', compact('recurringDonations'));
    }

    /**
     * Pause recurring donation
     */
    public function pause($id)
    {
        $recurring = RecurringDonation::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if ($recurring->payment_method === 'stripe') {
            // Pause in Stripe
            \Stripe\Stripe::setApiKey(config('stripe.stripe_secret'));
            \Stripe\Subscription::update($recurring->subscription_id, [
                'pause_collection' => ['behavior' => 'void'],
            ]);
        }

        $recurring->pause();

        return redirect()->back()->with('success', 'Recurring donation paused.');
    }

    /**
     * Resume recurring donation
     */
    public function resume($id)
    {
        $recurring = RecurringDonation::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if ($recurring->payment_method === 'stripe') {
            // Resume in Stripe
            \Stripe\Stripe::setApiKey(config('stripe.stripe_secret'));
            \Stripe\Subscription::update($recurring->subscription_id, [
                'pause_collection' => '',
            ]);
        }

        $recurring->resume();

        return redirect()->back()->with('success', 'Recurring donation resumed.');
    }

    /**
     * Cancel recurring donation
     */
    public function cancel(Request $request, $id)
    {
        $recurring = RecurringDonation::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if ($recurring->payment_method === 'stripe') {
            // Cancel in Stripe
            \Stripe\Stripe::setApiKey(config('stripe.stripe_secret'));
            \Stripe\Subscription::update($recurring->subscription_id, [
                'cancel_at_period_end' => true,
            ]);
        }

        $recurring->cancel($request->reason);

        return redirect()->back()->with('success', 'Recurring donation cancelled.');
    }

    /**
     * Update recurring donation amount
     */
    public function updateAmount(Request $request, $id)
    {
        $request->validate([
            'amount' => 'required|numeric|min:100',
        ]);

        $recurring = RecurringDonation::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        // For Stripe, we'd need to update the subscription
        // This is simplified for now
        $recurring->update(['amount' => $request->amount]);

        return redirect()->back()->with('success', 'Donation amount updated.');
    }
}
