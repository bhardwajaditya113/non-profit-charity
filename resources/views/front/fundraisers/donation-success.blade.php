@extends('front.layouts.app')

@section('main_content')
<div class="page-top" style="background-image: url({{ asset('uploads/'.$global_setting_data->banner) }})">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h2>Donation Successful</h2>
                <div class="breadcrumb-container">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                        <li class="breadcrumb-item active">Thank You</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="success-page pt_70 pb_70">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card text-center">
                    <div class="card-body p-5">
                        <div class="success-icon mb-4">
                            <i class="fas fa-check-circle text-success" style="font-size: 80px;"></i>
                        </div>
                        
                        <h2 class="mb-3">Thank You for Your Generous Donation!</h2>
                        <p class="lead mb-4">Your support means the world to us and will make a real difference.</p>

                        <div class="donation-details p-4 bg-light rounded mb-4">
                            <div class="row">
                                <div class="col-md-6 text-start mb-3">
                                    <p class="mb-1"><strong>Donation Amount:</strong></p>
                                    <h3 class="text-success mb-0">{{ $donation->formatted_amount }}</h3>
                                </div>
                                <div class="col-md-6 text-start mb-3">
                                    <p class="mb-1"><strong>Donation ID:</strong></p>
                                    <p class="mb-0">#{{ $donation->id }}</p>
                                    <p class="mb-1 mt-2"><strong>Payment Method:</strong></p>
                                    <p class="mb-0 text-uppercase">{{ $donation->payment_method }}</p>
                                </div>
                                <div class="col-12 text-start">
                                    <p class="mb-1"><strong>Fundraiser:</strong></p>
                                    <p class="mb-0">
                                        <a href="{{ route('fundraiser.show', $donation->fundraiser->slug) }}">
                                            {{ $donation->fundraiser->title }}
                                        </a>
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-info">
                            <i class="fas fa-envelope"></i> A donation receipt has been sent to <strong>{{ $donation->donor_email }}</strong>
                        </div>

                        @if($donation->fundraiser->progress_percentage >= 100)
                        <div class="alert alert-success">
                            <i class="fas fa-trophy"></i> <strong>Amazing!</strong> This fundraiser has reached its goal thanks to supporters like you!
                        </div>
                        @endif

                        <div class="mt-4">
                            <h5 class="mb-3">What's Next?</h5>
                            <div class="row text-start">
                                <div class="col-md-4 mb-3">
                                    <div class="next-step p-3 border rounded">
                                        <i class="fas fa-bell fa-2x text-primary mb-2"></i>
                                        <h6>Get Updates</h6>
                                        <p class="small mb-0">You'll receive updates on how your donation is making an impact.</p>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <div class="next-step p-3 border rounded">
                                        <i class="fas fa-share-alt fa-2x text-info mb-2"></i>
                                        <h6>Spread the Word</h6>
                                        <p class="small mb-0">Help reach more people by sharing this fundraiser.</p>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <div class="next-step p-3 border rounded">
                                        <i class="fas fa-file-invoice fa-2x text-success mb-2"></i>
                                        <h6>Tax Receipt</h6>
                                        <p class="small mb-0">Your 80G tax receipt will be emailed within 24 hours.</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="action-buttons mt-4">
                            <a href="{{ route('fundraiser.show', $donation->fundraiser->slug) }}" class="btn btn-primary me-2">
                                <i class="fas fa-arrow-left"></i> Back to Fundraiser
                            </a>
                            <a href="{{ route('fundraisers') }}" class="btn btn-outline-primary">
                                <i class="fas fa-search"></i> Explore More Fundraisers
                            </a>
                        </div>

                        <div class="share-section mt-5 pt-4 border-top">
                            <h5 class="mb-3">Share This Fundraiser</h5>
                            <div class="d-flex justify-content-center gap-2">
                                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(route('fundraiser.show', $donation->fundraiser->slug)) }}" 
                                   target="_blank" 
                                   class="btn btn-primary">
                                    <i class="fab fa-facebook-f"></i> Facebook
                                </a>
                                <a href="https://twitter.com/intent/tweet?url={{ urlencode(route('fundraiser.show', $donation->fundraiser->slug)) }}&text={{ urlencode($donation->fundraiser->title) }}" 
                                   target="_blank" 
                                   class="btn btn-info">
                                    <i class="fab fa-twitter"></i> Twitter
                                </a>
                                <a href="https://wa.me/?text={{ urlencode($donation->fundraiser->title . ' ' . route('fundraiser.show', $donation->fundraiser->slug)) }}" 
                                   target="_blank" 
                                   class="btn btn-success">
                                    <i class="fab fa-whatsapp"></i> WhatsApp
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Related Causes -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h5 class="mb-0">Support More Causes</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            @php
                            $moreFundraisers = App\Models\Fundraiser::where('status', 'active')
                                ->where('id', '!=', $donation->fundraiser_id)
                                ->inRandomOrder()
                                ->take(3)
                                ->get();
                            @endphp
                            
                            @foreach($moreFundraisers as $fundraiser)
                            <div class="col-md-4">
                                <div class="card h-100">
                                    <img src="{{ $fundraiser->featured_photo_url }}" class="card-img-top" alt="{{ $fundraiser->title }}" style="height: 150px; object-fit: cover;">
                                    <div class="card-body">
                                        <h6>{{ Str::limit($fundraiser->title, 50) }}</h6>
                                        <div class="progress mb-2" style="height: 5px;">
                                            <div class="progress-bar bg-success" style="width: {{ $fundraiser->progress_percentage }}%"></div>
                                        </div>
                                        <small class="text-muted">{{ $fundraiser->progress_percentage }}% funded</small>
                                        <div class="mt-2">
                                            <a href="{{ route('fundraiser.show', $fundraiser->slug) }}" class="btn btn-sm btn-outline-primary w-100">View Details</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
