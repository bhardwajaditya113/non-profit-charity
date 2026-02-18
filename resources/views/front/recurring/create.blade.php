@extends('front.layouts.app')

@section('main_content')
<div class="page-top" style="background-image: url({{ asset('uploads/banner.jpg') }})">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h2>Setup Recurring Donation</h2>
                <div class="breadcrumb-container">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                        <li class="breadcrumb-item active">Monthly Giving</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="page-content pt-5 pb-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0"><i class="fas fa-heart"></i> Become a Monthly Donor</h4>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> 
                            <strong>Monthly giving</strong> provides sustainable support for ongoing programs. You can pause, resume, or cancel anytime.
                        </div>

                        <form action="{{ route('recurring.store') }}" method="POST" id="recurringForm">
                            @csrf
                            
                            <!-- Select Cause -->
                            <div class="form-group">
                                <label>Support a Specific Cause (Optional)</label>
                                <select name="cause_id" class="form-control">
                                    <option value="">General Donation</option>
                                    @foreach($causes as $cause)
                                    <option value="{{ $cause->id }}" {{ $selectedCause && $selectedCause->id == $cause->id ? 'selected' : '' }}>
                                        {{ $cause->name }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Interval Selection -->
                            <div class="form-group">
                                <label>Donation Frequency *</label>
                                <div class="row">
                                    @foreach($intervals as $key => $label)
                                    <div class="col-md-4">
                                        <div class="custom-control custom-radio">
                                            <input type="radio" 
                                                   id="interval_{{ $key }}" 
                                                   name="interval" 
                                                   class="custom-control-input interval-radio" 
                                                   value="{{ $key }}"
                                                   {{ $key == 'monthly' ? 'checked' : '' }}
                                                   required>
                                            <label class="custom-control-label" for="interval_{{ $key }}">
                                                <strong>{{ $label }}</strong>
                                            </label>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Amount Selection -->
                            <div class="form-group">
                                <label>Select Amount *</label>
                                <div class="row amount-buttons" id="monthlyAmounts">
                                    @foreach([500, 1000, 2000, 5000] as $amount)
                                    <div class="col-6 col-md-3 mb-2">
                                        <button type="button" class="btn btn-outline-primary btn-block amount-btn" data-amount="{{ $amount }}">
                                            ₹{{ number_format($amount) }}
                                        </button>
                                    </div>
                                    @endforeach
                                </div>
                                <div class="row amount-buttons d-none" id="quarterlyAmounts">
                                    @foreach([1500, 3000, 6000, 15000] as $amount)
                                    <div class="col-6 col-md-3 mb-2">
                                        <button type="button" class="btn btn-outline-primary btn-block amount-btn" data-amount="{{ $amount }}">
                                            ₹{{ number_format($amount) }}
                                        </button>
                                    </div>
                                    @endforeach
                                </div>
                                <div class="row amount-buttons d-none" id="yearlyAmounts">
                                    @foreach([6000, 12000, 24000, 60000] as $amount)
                                    <div class="col-6 col-md-3 mb-2">
                                        <button type="button" class="btn btn-outline-primary btn-block amount-btn" data-amount="{{ $amount }}">
                                            ₹{{ number_format($amount) }}
                                        </button>
                                    </div>
                                    @endforeach
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Or Enter Custom Amount *</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">₹</span>
                                    </div>
                                    <input type="number" 
                                           name="amount" 
                                           id="customAmount" 
                                           class="form-control" 
                                           min="100" 
                                           placeholder="Enter amount"
                                           required>
                                </div>
                            </div>

                            <!-- Annual Impact Calculator -->
                            <div class="card bg-light mb-3">
                                <div class="card-body">
                                    <h5 class="mb-3"><i class="fas fa-calculator"></i> Your Annual Impact</h5>
                                    <div class="row text-center">
                                        <div class="col-md-4">
                                            <h3 class="text-primary" id="annualAmount">₹12,000</h3>
                                            <p class="text-muted mb-0">Annual Contribution</p>
                                        </div>
                                        <div class="col-md-4">
                                            <h3 class="text-success" id="impactNumber">24</h3>
                                            <p class="text-muted mb-0">Children Supported</p>
                                        </div>
                                        <div class="col-md-4">
                                            <h3 class="text-info" id="mealsProvided">730</h3>
                                            <p class="text-muted mb-0">Meals Provided</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Payment Method -->
                            <div class="form-group">
                                <label>Payment Method *</label>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="custom-control custom-radio">
                                            <input type="radio" 
                                                   id="payment_stripe" 
                                                   name="payment_method" 
                                                   class="custom-control-input" 
                                                   value="stripe" 
                                                   checked>
                                            <label class="custom-control-label" for="payment_stripe">
                                                <i class="fab fa-cc-stripe"></i> Credit/Debit Card
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="custom-control custom-radio">
                                            <input type="radio" 
                                                   id="payment_paypal" 
                                                   name="payment_method" 
                                                   class="custom-control-input" 
                                                   value="paypal">
                                            <label class="custom-control-label" for="payment_paypal">
                                                <i class="fab fa-paypal"></i> PayPal
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Stripe Card Element -->
                            <div id="stripePaymentSection">
                                <div class="form-group">
                                    <label>Card Details</label>
                                    <div id="card-element" class="form-control" style="height: 40px; padding-top: 10px;"></div>
                                    <div id="card-errors" class="text-danger mt-2"></div>
                                </div>
                            </div>

                            <!-- Donor Information -->
                            <div class="form-group">
                                <label>Your Name *</label>
                                <input type="text" 
                                       name="donor_name" 
                                       class="form-control" 
                                       value="{{ Auth::check() ? Auth::user()->name : '' }}" 
                                       required>
                            </div>

                            <div class="form-group">
                                <label>Email Address *</label>
                                <input type="email" 
                                       name="donor_email" 
                                       class="form-control" 
                                       value="{{ Auth::check() ? Auth::user()->email : '' }}" 
                                       required>
                            </div>

                            <div class="form-group">
                                <label>Phone Number (Optional)</label>
                                <input type="tel" 
                                       name="donor_phone" 
                                       class="form-control" 
                                       placeholder="+1234567890">
                            </div>

                            <!-- Terms -->
                            <div class="form-group">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="agreeTerms" required>
                                    <label class="custom-control-label" for="agreeTerms">
                                        I understand this is a recurring donation that will be charged automatically. 
                                        I can cancel anytime from my dashboard.
                                    </label>
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <button type="submit" class="btn btn-success btn-lg btn-block" id="submitBtn">
                                <i class="fas fa-heart"></i> Start Monthly Giving
                            </button>

                            <div class="text-center mt-3">
                                <small class="text-muted">
                                    <i class="fas fa-lock"></i> Secure payment powered by Stripe. Your subscription can be managed anytime.
                                </small>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Benefits Section -->
                <div class="row mt-4">
                    <div class="col-md-4">
                        <div class="text-center">
                            <i class="fas fa-calendar-check fa-3x text-primary mb-3"></i>
                            <h5>Hassle-Free</h5>
                            <p class="text-muted">Automatic monthly deduction</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center">
                            <i class="fas fa-times-circle fa-3x text-primary mb-3"></i>
                            <h5>Cancel Anytime</h5>
                            <p class="text-muted">No long-term commitment required</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center">
                            <i class="fas fa-chart-line fa-3x text-primary mb-3"></i>
                            <h5>Track Impact</h5>
                            <p class="text-muted">See your cumulative contribution</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://js.stripe.com/v3/"></script>
<script>
// Initialize Stripe
const stripe = Stripe('{{ config("stripe.stripe_key") }}');
const elements = stripe.elements();
const cardElement = elements.create('card');
cardElement.mount('#card-element');

// Handle card errors
cardElement.on('change', function(event) {
    const displayError = document.getElementById('card-errors');
    if (event.error) {
        displayError.textContent = event.error.message;
    } else {
        displayError.textContent = '';
    }
});

// Amount button handling
document.querySelectorAll('.amount-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        document.querySelectorAll('.amount-btn').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        document.getElementById('customAmount').value = this.dataset.amount;
        updateImpact();
    });
});

// Custom amount change
document.getElementById('customAmount').addEventListener('input', updateImpact);

// Interval change
document.querySelectorAll('.interval-radio').forEach(radio => {
    radio.addEventListener('change', function() {
        // Show appropriate amount buttons
        document.querySelectorAll('.amount-buttons').forEach(div => div.classList.add('d-none'));
        document.getElementById(this.value + 'Amounts').classList.remove('d-none');
        
        // Reset selection
        document.querySelectorAll('.amount-btn').forEach(b => b.classList.remove('active'));
        document.getElementById('customAmount').value = '';
        updateImpact();
    });
});

// Update impact calculator
function updateImpact() {
    const amount = parseFloat(document.getElementById('customAmount').value) || 0;
    const interval = document.querySelector('input[name="interval"]:checked').value;
    
    let annualAmount = 0;
    if (interval === 'monthly') annualAmount = amount * 12;
    else if (interval === 'quarterly') annualAmount = amount * 4;
    else if (interval === 'yearly') annualAmount = amount;
    
    document.getElementById('annualAmount').textContent = '₹' + annualAmount.toLocaleString();
    document.getElementById('impactNumber').textContent = Math.floor(annualAmount / 500);
    document.getElementById('mealsProvided').textContent = Math.floor(annualAmount / 50);
}

// Form submission
document.getElementById('recurringForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const submitBtn = document.getElementById('submitBtn');
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
    
    try {
        // Create payment method
        const {paymentMethod, error} = await stripe.createPaymentMethod({
            type: 'card',
            card: cardElement,
            billing_details: {
                name: document.querySelector('[name="donor_name"]').value,
                email: document.querySelector('[name="donor_email"]').value,
            },
        });
        
        if (error) {
            throw new Error(error.message);
        }
        
        // Add payment method ID to form
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'payment_method_id';
        input.value = paymentMethod.id;
        this.appendChild(input);
        
        // Submit form
        this.submit();
        
    } catch (error) {
        document.getElementById('card-errors').textContent = error.message;
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="fas fa-heart"></i> Start Monthly Giving';
    }
});

// Initial impact calculation
updateImpact();
</script>
@endpush
@endsection
