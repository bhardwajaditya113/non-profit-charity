@extends('front.layouts.app')

@section('main_content')
<div class="page-top" style="background-image: url({{ $global_setting_data && $global_setting_data->banner ? asset('uploads/'.$global_setting_data->banner) : asset('uploads/default-banner.jpg') }})">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h2>Support {{ $fundraiser->title }}</h2>
                <div class="breadcrumb-container">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('fundraisers') }}">Fundraisers</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('fundraiser.show', $fundraiser->slug) }}">{{ Str::limit($fundraiser->title, 30) }}</a></li>
                        <li class="breadcrumb-item active">Donate</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="donate-page pt_50 pb_70">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body p-4">
                        <!-- Campaign Summary -->
                        <div class="campaign-summary mb-4 p-3 bg-light rounded">
                            <div class="row align-items-center">
                                <div class="col-md-3">
                                    <img src="{{ $fundraiser->featured_photo_url }}" alt="{{ $fundraiser->title }}" class="img-fluid rounded">
                                </div>
                                <div class="col-md-9">
                                    <h5>{{ $fundraiser->title }}</h5>
                                    <p class="mb-2 text-muted">{{ $fundraiser->short_description }}</p>
                                    <div class="progress" style="height: 10px;">
                                        <div class="progress-bar bg-success" style="width: {{ $fundraiser->progress_percentage }}%"></div>
                                    </div>
                                    <small class="text-muted">₹{{ number_format($fundraiser->raised_amount, 0) }} raised of ₹{{ number_format($fundraiser->goal_amount, 0) }}</small>
                                </div>
                            </div>
                        </div>

                        <h4 class="mb-4">Enter Donation Amount</h4>

                        <!-- Suggested Amounts -->
                        <div class="suggested-amounts mb-4">
                            <div class="row g-2">
                                @foreach($suggestedAmounts as $amount)
                                <div class="col-4 col-md-2">
                                    <button type="button" class="btn btn-outline-primary w-100 amount-btn" data-amount="{{ $amount }}">
                                        ₹{{ number_format($amount, 0) }}
                                    </button>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Custom Amount -->
                        <div class="mb-4">
                            <label class="form-label">Or enter custom amount</label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text">₹</span>
                                <input type="number" class="form-control" id="customAmount" placeholder="Enter amount" min="100">
                            </div>
                            <small class="text-muted">Minimum donation: ₹100</small>
                        </div>

                        <!-- Donor Information Form -->
                        <form id="donationForm">
                            @csrf
                            <h5 class="mb-3">Your Information</h5>
                            
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Full Name *</label>
                                    <input type="text" name="donor_name" class="form-control" value="{{ auth()->check() ? auth()->user()->name : '' }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Email Address *</label>
                                    <input type="email" name="donor_email" class="form-control" value="{{ auth()->check() ? auth()->user()->email : '' }}" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Phone Number (Optional)</label>
                                <input type="tel" name="donor_phone" class="form-control" value="{{ auth()->check() ? auth()->user()->phone : '' }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Message of Support (Optional)</label>
                                <textarea name="message" class="form-control" rows="3" placeholder="Share a message of support..."></textarea>
                            </div>

                            <div class="mb-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="is_anonymous" id="isAnonymous">
                                    <label class="form-check-label" for="isAnonymous">
                                        Donate anonymously
                                    </label>
                                </div>
                            </div>

                            <!-- Payment Method Selection -->
                            <h5 class="mb-3">Payment Method</h5>
                            <div class="payment-methods mb-4">
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="radio" name="payment_method" id="paymentStripe" value="stripe" checked>
                                    <label class="form-check-label" for="paymentStripe">
                                        <i class="fab fa-cc-stripe"></i> Credit/Debit Card (Stripe)
                                    </label>
                                </div>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="radio" name="payment_method" id="paymentPaypal" value="paypal">
                                    <label class="form-check-label" for="paymentPaypal">
                                        <i class="fab fa-paypal"></i> PayPal
                                    </label>
                                </div>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="radio" name="payment_method" id="paymentRazorpay" value="razorpay">
                                    <label class="form-check-label" for="paymentRazorpay">
                                        <i class="fas fa-credit-card"></i> UPI / Cards / Net Banking (Razorpay)
                                    </label>
                                </div>
                            </div>

                            <!-- Stripe Card Element -->
                            <div id="stripeCardSection">
                                <div id="card-element" class="form-control mb-3" style="height: 40px; padding: 10px;"></div>
                                <div id="card-errors" role="alert" class="text-danger mb-3"></div>
                            </div>

                            <!-- Fee Information -->
                            <div class="alert alert-info mb-4">
                                <small>
                                    <i class="fas fa-info-circle"></i> 
                                    A 5% platform fee and payment processing fees will be deducted from your donation.
                                </small>
                            </div>

                            <!-- Submit Button -->
                            <div class="d-grid">
                                <button type="submit" class="btn btn-success btn-lg" id="submitBtn">
                                    <i class="fas fa-heart"></i> Donate Now
                                </button>
                            </div>

                            <div class="text-center mt-3">
                                <small class="text-muted">
                                    <i class="fas fa-lock"></i> Your payment is secure and encrypted
                                </small>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-shield-alt"></i> Why Donate?</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled mb-0">
                            <li class="mb-2"><i class="fas fa-check-circle text-success"></i> Make a direct impact</li>
                            <li class="mb-2"><i class="fas fa-check-circle text-success"></i> 80G tax exemption available</li>
                            <li class="mb-2"><i class="fas fa-check-circle text-success"></i> Secure payment processing</li>
                            <li class="mb-2"><i class="fas fa-check-circle text-success"></i> Instant donation receipt</li>
                            <li class="mb-2"><i class="fas fa-check-circle text-success"></i> Track campaign progress</li>
                        </ul>
                    </div>
                </div>

                <div class="card mt-3">
                    <div class="card-body">
                        <h6 class="mb-3">Recent Donors</h6>
                        @if($fundraiser->donations->count() > 0)
                            @foreach($fundraiser->donations->take(5) as $donation)
                            <div class="donor-item mb-2 pb-2 border-bottom">
                                <div class="d-flex justify-content-between">
                                    <small><strong>{{ $donation->display_name }}</strong></small>
                                    <small class="text-success">{{ $donation->formatted_amount }}</small>
                                </div>
                                <small class="text-muted">{{ $donation->created_at->diffForHumans() }}</small>
                            </div>
                            @endforeach
                        @else
                            <p class="text-muted small">Be the first to donate!</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.amount-btn.active {
    background-color: #198754;
    color: white;
    border-color: #198754;
}
.amount-btn:hover {
    background-color: #198754;
    color: white;
}
</style>

<script src="https://js.stripe.com/v3/"></script>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
// Amount selection
document.querySelectorAll('.amount-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        document.querySelectorAll('.amount-btn').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        document.getElementById('customAmount').value = this.dataset.amount;
    });
});

document.getElementById('customAmount').addEventListener('input', function() {
    document.querySelectorAll('.amount-btn').forEach(b => b.classList.remove('active'));
});

// Stripe setup - Initialize only if key exists
let stripe = null;
let elements = null;
let cardElement = null;

const stripeKey = '{{ config("stripe.stripe_pk") ?? "" }}';
if (stripeKey) {
    try {
        stripe = Stripe(stripeKey);
        elements = stripe.elements();
        cardElement = elements.create('card');
        cardElement.mount('#card-element');

        cardElement.on('change', function(event) {
            const displayError = document.getElementById('card-errors');
            if (event.error) {
                displayError.textContent = event.error.message;
            } else {
                displayError.textContent = '';
            }
        });
    } catch (error) {
        console.error('Stripe initialization error:', error);
    }
} else {
    console.warn('Stripe key not configured');
}

// Payment method toggle
document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
    radio.addEventListener('change', function() {
        const stripeSection = document.getElementById('stripeCardSection');
        if(this.value === 'stripe') {
            stripeSection.style.display = 'block';
        } else {
            stripeSection.style.display = 'none';
        }
    });
});

// Razorpay configuration
const razorpayOptions = {
    key: '{{ config("services.razorpay.key") }}',
    amount: 0, // Will be set dynamically
    currency: 'INR',
    name: '{{ config("app.name") }}',
    description: 'Donation to {{ $fundraiser->title }}',
    image: '{{ asset("uploads/" . ($global_setting_data->logo ?? "")) }}',
    prefill: {
        name: '{{ auth()->check() ? auth()->user()->name : "" }}',
        email: '{{ auth()->check() ? auth()->user()->email : "" }}',
        contact: '{{ auth()->check() ? auth()->user()->phone : "" }}'
    },
    theme: {
        color: '#198754'
    }
};

// Form submission
document.getElementById('donationForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const amount = document.getElementById('customAmount').value;
    if(!amount || amount < 100) {
        alert('Please enter an amount of at least ₹100');
        return;
    }

    const paymentMethod = document.querySelector('input[name="payment_method"]:checked').value;
    const submitBtn = document.getElementById('submitBtn');
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';

    if(paymentMethod === 'stripe') {
        // Check if Stripe is initialized
        if (!stripe || !cardElement) {
            alert('Stripe payment is not configured. Please select another payment method.');
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fas fa-heart"></i> Donate Now';
            return;
        }
        
        // Create payment method
        const {paymentMethod: stripePaymentMethod, error} = await stripe.createPaymentMethod({
            type: 'card',
            card: cardElement,
        });

        if(error) {
            document.getElementById('card-errors').textContent = error.message;
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fas fa-heart"></i> Donate Now';
            return;
        }

        // Create form and submit
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '{{ route("fundraiser.donate.stripe", $fundraiser->id) }}';
        
        // Add CSRF token
        const csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = '_token';
        csrfInput.value = '{{ csrf_token() }}';
        form.appendChild(csrfInput);
        
        const formData = new FormData(this);
        formData.append('amount', amount);
        formData.append('stripeToken', stripePaymentMethod.id);
        
        for (let [key, value] of formData.entries()) {
            if(key !== '_token') { // Skip duplicate CSRF token
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = key;
                input.value = value;
                form.appendChild(input);
            }
        }
        
        document.body.appendChild(form);
        form.submit();
        
    } else if(paymentMethod === 'paypal') {
        // Submit to PayPal
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '{{ route("fundraiser.donate.paypal", $fundraiser->id) }}';
        
        // Add CSRF token
        const csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = '_token';
        csrfInput.value = '{{ csrf_token() }}';
        form.appendChild(csrfInput);
        
        const formData = new FormData(this);
        formData.append('amount', amount);
        
        for (let [key, value] of formData.entries()) {
            if(key !== '_token') { // Skip duplicate CSRF token
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = key;
                input.value = value;
                form.appendChild(input);
            }
        }
        
        document.body.appendChild(form);
        form.submit();
    } else if(paymentMethod === 'razorpay') {
        // Razorpay payment
        const formData = new FormData(this);
        
        console.log('Razorpay payment initiated');
        console.log('Amount:', amount);
        console.log('Razorpay Key:', '{{ config("services.razorpay.key") }}');
        
        // Check if Razorpay is loaded
        if (typeof Razorpay === 'undefined') {
            alert('Razorpay SDK not loaded. Please refresh the page and try again.');
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fas fa-heart"></i> Donate Now';
            return;
        }
        
        // Update Razorpay options with current amount
        razorpayOptions.amount = amount * 100; // Convert to paise
        razorpayOptions.prefill.name = formData.get('donor_name');
        razorpayOptions.prefill.email = formData.get('donor_email');
        razorpayOptions.prefill.contact = formData.get('donor_phone');
        
        console.log('Opening Razorpay with options:', razorpayOptions);
        
        // Handle successful payment
        razorpayOptions.handler = function(response) {
            console.log('Payment successful:', response);
            
            // Create form and submit to backend
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '{{ route("fundraiser.donate.razorpay", $fundraiser->id) }}';
            
            // Add CSRF token
            const csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = '_token';
            csrfInput.value = '{{ csrf_token() }}';
            form.appendChild(csrfInput);
            
            // Add all form data
            formData.append('amount', amount);
            formData.append('razorpay_payment_id', response.razorpay_payment_id);
            formData.append('razorpay_order_id', response.razorpay_order_id || '');
            formData.append('razorpay_signature', response.razorpay_signature || '');
            
            for (let [key, value] of formData.entries()) {
                if(key !== '_token') { // Skip duplicate CSRF token
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = key;
                    input.value = value;
                    form.appendChild(input);
                }
            }
            
            document.body.appendChild(form);
            form.submit();
        };
        
        razorpayOptions.modal = {
            ondismiss: function() {
                console.log('Payment dismissed by user');
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="fas fa-heart"></i> Donate Now';
            }
        };
        
        try {
            const rzp = new Razorpay(razorpayOptions);
            rzp.open();
        } catch (error) {
            console.error('Error opening Razorpay:', error);
            alert('Error opening payment gateway: ' + error.message);
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fas fa-heart"></i> Donate Now';
        }
    }
});
</script>

@endsection
