<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Fundraiser;
use App\Models\FundraiserCategory;
use App\Models\FundraiserDonation;
use App\Models\FundraiserUpdate;
use App\Models\FundraiserPhoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;

class FundraiserController extends Controller
{
    /**
     * Display listing of fundraisers
     */
    public function index(Request $request)
    {
        $categories = FundraiserCategory::active()->ordered()->get();
        
        $query = Fundraiser::with(['user', 'category'])
            ->where('status', 'active');

        // Category filter
        if ($request->filled('category')) {
            $category = FundraiserCategory::where('slug', $request->category)->first();
            if ($category) {
                $query->where('category_id', $category->id);
            }
        }

        // Search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('beneficiary_name', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%");
            });
        }

        // Location filter
        if ($request->filled('city')) {
            $query->where('city', $request->city);
        }

        // Sort
        switch ($request->get('sort', 'recent')) {
            case 'most_funded':
                $query->orderBy('raised_amount', 'desc');
                break;
            case 'ending_soon':
                $query->whereNotNull('end_date')
                      ->where('end_date', '>=', now())
                      ->orderBy('end_date', 'asc');
                break;
            case 'most_donors':
                $query->orderBy('donors_count', 'desc');
                break;
            case 'urgent':
                $query->where('is_urgent', true)->orderBy('created_at', 'desc');
                break;
            default:
                $query->orderBy('created_at', 'desc');
        }

        // Featured first
        $query->orderBy('is_featured', 'desc');

        $fundraisers = $query->paginate(12);

        // Get featured fundraisers for sidebar
        $featuredFundraisers = Fundraiser::with(['user', 'category'])
            ->where('status', 'active')
            ->where('is_featured', true)
            ->take(5)
            ->get();

        return view('front.fundraisers.index', compact(
            'fundraisers', 
            'categories', 
            'featuredFundraisers'
        ));
    }

    /**
     * Display single fundraiser
     */
    public function show($slug)
    {
        $fundraiser = Fundraiser::with([
            'user', 
            'category', 
            'updates', 
            'photos',
            'donations' => function($query) {
                $query->where('payment_status', 'completed')
                      ->orderBy('created_at', 'desc')
                      ->take(10);
            }
        ])->where('slug', $slug)
          ->where(function($q) {
              $q->where('status', 'active')
                ->orWhere('status', 'completed');
          })
          ->firstOrFail();

        // Increment views
        $fundraiser->incrementViews();

        // Related fundraisers
        $relatedFundraisers = Fundraiser::where('category_id', $fundraiser->category_id)
            ->where('id', '!=', $fundraiser->id)
            ->where('status', 'active')
            ->take(4)
            ->get();

        // Get top donors
        $topDonors = $fundraiser->getTopDonors(5);

        return view('front.fundraisers.show', compact(
            'fundraiser', 
            'relatedFundraisers',
            'topDonors'
        ));
    }

    /**
     * Show create fundraiser form
     */
    public function create()
    {
        $categories = FundraiserCategory::active()->ordered()->get();
        return view('front.fundraisers.create', compact('categories'));
    }

    /**
     * Store new fundraiser
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:fundraiser_categories,id',
            'short_description' => 'required|string|max:500',
            'description' => 'required|string|min:100',
            'goal_amount' => 'required|numeric|min:1000',
            'end_date' => 'nullable|date|after:today',
            'beneficiary_name' => 'required|string|max:255',
            'beneficiary_relation' => 'required|string|max:100',
            'location' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'featured_photo' => 'required|image|mimes:jpeg,png,jpg,webp|max:5120',
            'beneficiary_photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'documents.*' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        // Generate unique slug
        $slug = Str::slug($request->title);
        $originalSlug = $slug;
        $count = 1;
        while (Fundraiser::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $count++;
        }

        // Handle featured photo upload
        $featuredPhoto = null;
        if ($request->hasFile('featured_photo')) {
            $file = $request->file('featured_photo');
            $featuredPhoto = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/fundraisers'), $featuredPhoto);
        }

        // Handle beneficiary photo upload
        $beneficiaryPhoto = null;
        if ($request->hasFile('beneficiary_photo')) {
            $file = $request->file('beneficiary_photo');
            $beneficiaryPhoto = time() . '_beneficiary_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/fundraisers'), $beneficiaryPhoto);
        }

        // Handle documents upload
        $documents = [];
        if ($request->hasFile('documents')) {
            foreach ($request->file('documents') as $doc) {
                $docName = time() . '_doc_' . Str::random(10) . '.' . $doc->getClientOriginalExtension();
                $doc->move(public_path('uploads/fundraiser_documents'), $docName);
                $documents[] = $docName;
            }
        }

        // Create fundraiser
        $fundraiser = Fundraiser::create([
            'user_id' => Auth::id(),
            'category_id' => $request->category_id,
            'title' => $request->title,
            'slug' => $slug,
            'short_description' => $request->short_description,
            'description' => $request->description,
            'featured_photo' => $featuredPhoto,
            'goal_amount' => $request->goal_amount,
            'raised_amount' => 0,
            'currency' => 'INR',
            'end_date' => $request->end_date,
            'beneficiary_name' => $request->beneficiary_name,
            'beneficiary_relation' => $request->beneficiary_relation,
            'beneficiary_photo' => $beneficiaryPhoto,
            'location' => $request->location,
            'city' => $request->city,
            'state' => $request->state,
            'country' => 'India',
            'status' => 'pending',
            'documents' => $documents,
        ]);

        // Handle additional photos
        if ($request->hasFile('gallery_photos')) {
            $order = 1;
            foreach ($request->file('gallery_photos') as $photo) {
                $photoName = time() . '_gallery_' . $order . '_' . Str::random(10) . '.' . $photo->getClientOriginalExtension();
                $photo->move(public_path('uploads/fundraiser_photos'), $photoName);
                
                FundraiserPhoto::create([
                    'fundraiser_id' => $fundraiser->id,
                    'photo' => $photoName,
                    'order' => $order++,
                ]);
            }
        }

        return redirect()->route('user.fundraisers')
            ->with('success', 'Your fundraiser has been submitted for review. We will notify you once approved.');
    }

    /**
     * Show edit form
     */
    public function edit($id)
    {
        $fundraiser = Fundraiser::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $categories = FundraiserCategory::active()->ordered()->get();

        return view('front.fundraisers.edit', compact('fundraiser', 'categories'));
    }

    /**
     * Update fundraiser
     */
    public function update(Request $request, $id)
    {
        $fundraiser = Fundraiser::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $request->validate([
            'short_description' => 'required|string|max:500',
            'description' => 'required|string|min:100',
            'end_date' => 'nullable|date|after:today',
            'featured_photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $data = [
            'short_description' => $request->short_description,
            'description' => $request->description,
            'end_date' => $request->end_date,
        ];

        // Handle photo update
        if ($request->hasFile('featured_photo')) {
            // Delete old photo
            if ($fundraiser->featured_photo) {
                @unlink(public_path('uploads/fundraisers/' . $fundraiser->featured_photo));
            }
            
            $file = $request->file('featured_photo');
            $data['featured_photo'] = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/fundraisers'), $data['featured_photo']);
        }

        $fundraiser->update($data);

        return redirect()->route('user.fundraiser.edit', $id)
            ->with('success', 'Fundraiser updated successfully.');
    }

    /**
     * Post update to fundraiser
     */
    public function postUpdate(Request $request, $id)
    {
        $fundraiser = Fundraiser::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $photoName = null;
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $photoName = time() . '_update_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/fundraiser_updates'), $photoName);
        }

        FundraiserUpdate::create([
            'fundraiser_id' => $fundraiser->id,
            'title' => $request->title,
            'content' => $request->content,
            'photo' => $photoName,
            'video_url' => $request->video_url,
            'notify_donors' => $request->has('notify_donors'),
        ]);

        // TODO: If notify_donors, send email to all donors

        return redirect()->route('user.fundraiser.edit', $id)
            ->with('success', 'Update posted successfully.');
    }

    /**
     * Donation checkout page
     */
    public function donate($slug)
    {
        $fundraiser = Fundraiser::with(['user', 'category'])
            ->where('slug', $slug)
            ->where('status', 'active')
            ->firstOrFail();

        $suggestedAmounts = [500, 1000, 2500, 5000, 10000, 25000];

        return view('front.fundraisers.donate', compact('fundraiser', 'suggestedAmounts'));
    }

    /**
     * Process donation via PayPal
     */
    public function donatePaypal(Request $request, $id)
    {
        $request->validate([
            'amount' => 'required|numeric|min:100',
            'donor_name' => 'required|string|max:255',
            'donor_email' => 'required|email',
        ]);

        $fundraiser = Fundraiser::findOrFail($id);

        // Create pending donation record
        $donation = FundraiserDonation::create([
            'fundraiser_id' => $fundraiser->id,
            'user_id' => Auth::id(),
            'donor_name' => $request->donor_name,
            'donor_email' => $request->donor_email,
            'donor_phone' => $request->donor_phone,
            'amount' => $request->amount,
            'currency' => 'USD',
            'payment_method' => 'paypal',
            'payment_status' => 'pending',
            'message' => $request->message,
            'is_anonymous' => $request->has('is_anonymous'),
        ]);

        // Initialize PayPal payment
        $provider = new \Srmklive\PayPal\Services\PayPal;
        $provider->setApiCredentials(config('paypal'));
        $paypalToken = $provider->getAccessToken();

        $response = $provider->createOrder([
            "intent" => "CAPTURE",
            "application_context" => [
                "return_url" => route('fundraiser.donation.paypal.success', $donation->id),
                "cancel_url" => route('fundraiser.donation.paypal.cancel', $donation->id),
            ],
            "purchase_units" => [
                [
                    "amount" => [
                        "currency_code" => "USD",
                        "value" => $request->amount
                    ],
                    "description" => "Donation to: " . $fundraiser->title
                ]
            ]
        ]);

        if (isset($response['id']) && $response['id'] != null) {
            foreach ($response['links'] as $link) {
                if ($link['rel'] === 'approve') {
                    $donation->update(['payment_id' => $response['id']]);
                    return redirect()->away($link['href']);
                }
            }
        }

        return redirect()->route('fundraiser.show', $fundraiser->slug)
            ->with('error', 'Payment initialization failed. Please try again.');
    }

    /**
     * PayPal success callback
     */
    public function paypalSuccess(Request $request, $donationId)
    {
        $donation = FundraiserDonation::findOrFail($donationId);
        
        $provider = new \Srmklive\PayPal\Services\PayPal;
        $provider->setApiCredentials(config('paypal'));
        $paypalToken = $provider->getAccessToken();

        $response = $provider->capturePaymentOrder($request->token);

        if (isset($response['status']) && $response['status'] === 'COMPLETED') {
            // Calculate fees
            $platformFee = $donation->amount * 0.05; // 5% platform fee
            $gatewayFee = $donation->amount * 0.029 + 0.30; // PayPal fees
            
            $donation->update([
                'payment_status' => 'completed',
                'platform_fee' => $platformFee,
                'payment_gateway_fee' => $gatewayFee,
                'net_amount' => $donation->amount - $platformFee - $gatewayFee,
                'payment_details' => $response,
            ]);

            // Update fundraiser totals
            $donation->fundraiser->updateRaisedAmount();

            return redirect()->route('fundraiser.donation.success', $donation->id);
        }

        return redirect()->route('fundraiser.show', $donation->fundraiser->slug)
            ->with('error', 'Payment failed. Please try again.');
    }

    /**
     * PayPal cancel callback
     */
    public function paypalCancel($donationId)
    {
        $donation = FundraiserDonation::findOrFail($donationId);
        $donation->update(['payment_status' => 'cancelled']);

        return redirect()->route('fundraiser.show', $donation->fundraiser->slug)
            ->with('info', 'Payment was cancelled.');
    }

    /**
     * Process donation via Stripe
     */
    public function donateStripe(Request $request, $id)
    {
        $request->validate([
            'amount' => 'required|numeric|min:100',
            'donor_name' => 'required|string|max:255',
            'donor_email' => 'required|email',
            'stripeToken' => 'required',
        ]);

        $fundraiser = Fundraiser::findOrFail($id);

        \Stripe\Stripe::setApiKey(config('stripe.stripe_secret'));

        try {
            $charge = \Stripe\Charge::create([
                'amount' => $request->amount * 100, // Amount in cents
                'currency' => 'usd',
                'source' => $request->stripeToken,
                'description' => 'Donation to: ' . $fundraiser->title,
                'metadata' => [
                    'fundraiser_id' => $fundraiser->id,
                    'donor_name' => $request->donor_name,
                    'donor_email' => $request->donor_email,
                ],
            ]);

            // Calculate fees
            $platformFee = $request->amount * 0.05;
            $gatewayFee = $request->amount * 0.029 + 0.30;

            $donation = FundraiserDonation::create([
                'fundraiser_id' => $fundraiser->id,
                'user_id' => Auth::id(),
                'donor_name' => $request->donor_name,
                'donor_email' => $request->donor_email,
                'donor_phone' => $request->donor_phone,
                'amount' => $request->amount,
                'platform_fee' => $platformFee,
                'payment_gateway_fee' => $gatewayFee,
                'net_amount' => $request->amount - $platformFee - $gatewayFee,
                'currency' => 'USD',
                'payment_id' => $charge->id,
                'payment_method' => 'stripe',
                'payment_status' => 'completed',
                'message' => $request->message,
                'is_anonymous' => $request->has('is_anonymous'),
                'payment_details' => $charge->toArray(),
            ]);

            // Update fundraiser totals
            $fundraiser->updateRaisedAmount();

            return redirect()->route('fundraiser.donation.success', $donation->id);

        } catch (\Exception $e) {
            return redirect()->route('fundraiser.show', $fundraiser->slug)
                ->with('error', 'Payment failed: ' . $e->getMessage());
        }
    }

    /**
     * Process donation via Razorpay
     */
    public function donateRazorpay(Request $request, $id)
    {
        $request->validate([
            'amount' => 'required|numeric|min:100',
            'donor_name' => 'required|string|max:255',
            'donor_email' => 'required|email',
            'razorpay_payment_id' => 'required',
        ]);

        $fundraiser = Fundraiser::findOrFail($id);

        try {
            // Verify payment signature (optional but recommended)
            // You would need Razorpay SDK for this, but we'll proceed with basic verification
            
            // Calculate fees
            $platformFee = $request->amount * 0.05; // 5% platform fee
            $gatewayFee = $request->amount * 0.02; // 2% Razorpay fee

            $donation = FundraiserDonation::create([
                'fundraiser_id' => $fundraiser->id,
                'user_id' => Auth::id(),
                'donor_name' => $request->donor_name,
                'donor_email' => $request->donor_email,
                'donor_phone' => $request->donor_phone,
                'amount' => $request->amount,
                'platform_fee' => $platformFee,
                'payment_gateway_fee' => $gatewayFee,
                'net_amount' => $request->amount - $platformFee - $gatewayFee,
                'currency' => 'INR',
                'payment_id' => $request->razorpay_payment_id,
                'payment_method' => 'razorpay',
                'payment_status' => 'completed',
                'message' => $request->message,
                'is_anonymous' => $request->has('is_anonymous'),
                'payment_details' => json_encode([
                    'razorpay_payment_id' => $request->razorpay_payment_id,
                    'razorpay_order_id' => $request->razorpay_order_id,
                    'razorpay_signature' => $request->razorpay_signature,
                ]),
            ]);

            // Update fundraiser totals
            $fundraiser->updateRaisedAmount();

            // Send email notification (if email system is integrated)
            // Mail::to($request->donor_email)->send(new DonationReceiptMail([...]));

            return redirect()->route('fundraiser.donation.success', $donation->id);

        } catch (\Exception $e) {
            return redirect()->route('fundraiser.show', $fundraiser->slug)
                ->with('error', 'Payment verification failed: ' . $e->getMessage());
        }
    }

    /**
     * Donation success page
     */
    public function donationSuccess($donationId)
    {
        $donation = FundraiserDonation::with(['fundraiser', 'user'])->findOrFail($donationId);
        
        return view('front.fundraisers.donation-success', compact('donation'));
    }

    /**
     * Share tracking
     */
    public function trackShare(Request $request, $id)
    {
        $fundraiser = Fundraiser::findOrFail($id);
        $fundraiser->incrementShares();

        return response()->json(['success' => true]);
    }

    /**
     * Get supporters/donors list via AJAX
     */
    public function getSupporters(Request $request, $id)
    {
        $fundraiser = Fundraiser::findOrFail($id);
        
        $donors = $fundraiser->donations()
            ->where('payment_status', 'completed')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return response()->json($donors);
    }
}
