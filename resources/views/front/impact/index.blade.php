@extends('front.layouts.app')

@section('main_content')
<div class="page-top" style="background-image: url({{ asset('uploads/'.$global_setting_data->banner) }})">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h2>Our Impact</h2>
                <div class="breadcrumb-container">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                        <li class="breadcrumb-item active">Impact</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="impact-page pt_70 pb_70">
    <div class="container">
        <!-- Live Statistics -->
        <div class="text-center mb-5">
            <h2 class="mb-3">Our Impact in Numbers</h2>
            <p class="lead text-muted">Real-time statistics showing the difference we're making together</p>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-lg-3 col-md-6">
                <div class="stat-card text-center p-4 border rounded h-100">
                    <i class="fas fa-hand-holding-heart fa-3x text-primary mb-3"></i>
                    <h2 class="counter mb-2" data-target="{{ $stats['total_raised'] }}">0</h2>
                    <p class="text-muted mb-0">Total Amount Raised</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="stat-card text-center p-4 border rounded h-100">
                    <i class="fas fa-users fa-3x text-success mb-3"></i>
                    <h2 class="counter mb-2" data-target="{{ $stats['total_donors'] }}">0</h2>
                    <p class="text-muted mb-0">Total Donors</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="stat-card text-center p-4 border rounded h-100">
                    <i class="fas fa-heart fa-3x text-danger mb-3"></i>
                    <h2 class="counter mb-2" data-target="{{ $stats['total_campaigns'] }}">0</h2>
                    <p class="text-muted mb-0">Total Campaigns</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="stat-card text-center p-4 border rounded h-100">
                    <i class="fas fa-check-circle fa-3x text-warning mb-3"></i>
                    <h2><span class="counter" data-target="{{ $stats['completed_campaigns'] }}">0</span>/<span class="counter" data-target="{{ $stats['total_campaigns'] }}">0</span></h2>
                    <p class="text-muted mb-0">Completed Campaigns</p>
                </div>
            </div>
        </div>

        <!-- Additional Stats -->
        @if($impactStats->count() > 0)
        <div class="row g-4 mb-5">
            @foreach($impactStats as $stat)
            <div class="col-lg-3 col-md-6">
                <div class="stat-card text-center p-4 bg-light rounded h-100">
                    @if($stat->icon)
                    <i class="{{ $stat->icon }} fa-3x text-info mb-3"></i>
                    @endif
                    <h2 class="mb-2">
                        @if($stat->is_animated)
                        <span class="counter" data-target="{{ $stat->value }}">0</span>{{ $stat->suffix }}
                        @else
                        {{ $stat->prefix }}{{ $stat->value }}{{ $stat->suffix }}
                        @endif
                    </h2>
                    <p class="text-muted mb-0">{{ $stat->label }}</p>
                    @if($stat->description)
                    <small class="text-muted">{{ $stat->description }}</small>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
        @endif

        <!-- Trust & Certifications -->
        @if($trustBadges->count() > 0)
        <div class="trust-section mb-5">
            <div class="text-center mb-4">
                <h3>Trust & Certifications</h3>
                <p class="text-muted">Recognized and certified by leading organizations</p>
            </div>
            <div class="row justify-content-center g-4">
                @foreach($trustBadges as $badge)
                <div class="col-lg-2 col-md-3 col-sm-4 col-6">
                    <div class="trust-badge text-center p-3 border rounded h-100">
                        <a href="{{ $badge->link }}" target="_blank" title="{{ $badge->description }}">
                            <img src="{{ $badge->image_url }}" alt="{{ $badge->name }}" class="img-fluid mb-2" style="max-height: 80px;">
                            <p class="small mb-0"><strong>{{ $badge->name }}</strong></p>
                            @if($badge->year)
                            <small class="text-muted">{{ $badge->year }}</small>
                            @endif
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Success Stories -->
        @if($completedCauses->count() > 0 || $successStories->count() > 0)
        <div class="success-stories mb-5">
            <div class="text-center mb-4">
                <h3>Success Stories</h3>
                <p class="text-muted">Lives changed, dreams fulfilled</p>
            </div>
            
            <div class="row g-4">
                @foreach($completedCauses as $cause)
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100">
                        <img src="{{ asset('uploads/'.$cause->featured_photo) }}" class="card-img-top" alt="{{ $cause->name }}" style="height: 200px; object-fit: cover;">
                        <div class="card-body">
                            <span class="badge bg-success mb-2"><i class="fas fa-check"></i> Goal Achieved</span>
                            <h5 class="card-title">{{ Str::limit($cause->name, 50) }}</h5>
                            <p class="card-text">{{ Str::limit($cause->short_description, 100) }}</p>
                            <div class="d-flex justify-content-between">
                                <strong class="text-success">${{ number_format($cause->raised, 0) }}</strong>
                                <span class="text-muted">raised</span>
                            </div>
                        </div>
                        <div class="card-footer">
                            <a href="{{ route('cause', $cause->slug) }}" class="btn btn-sm btn-outline-primary w-100">View Story</a>
                        </div>
                    </div>
                </div>
                @endforeach

                @foreach($successStories->take(3) as $fundraiser)
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100">
                        <img src="{{ $fundraiser->featured_photo_url }}" class="card-img-top" alt="{{ $fundraiser->title }}" style="height: 200px; object-fit: cover;">
                        <div class="card-body">
                            <span class="badge bg-success mb-2"><i class="fas fa-check"></i> Completed</span>
                            <h5 class="card-title">{{ Str::limit($fundraiser->title, 50) }}</h5>
                            <p class="card-text">{{ Str::limit($fundraiser->short_description, 100) }}</p>
                            <div class="d-flex justify-content-between">
                                <strong class="text-success">₹{{ number_format($fundraiser->raised_amount, 0) }}</strong>
                                <span class="text-muted">raised</span>
                            </div>
                        </div>
                        <div class="card-footer">
                            <a href="{{ route('fundraiser.show', $fundraiser->slug) }}" class="btn btn-sm btn-outline-primary w-100">View Story</a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Financial Transparency -->
        @if($financialReports->count() > 0)
        <div class="financial-transparency mb-5">
            <div class="text-center mb-4">
                <h3>Financial Transparency</h3>
                <p class="text-muted">Complete transparency in how we use your donations</p>
            </div>
            
            <div class="card">
                <div class="card-body">
                    <div class="accordion" id="reportsAccordion">
                        @foreach($financialReports as $year => $reports)
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button {{ $loop->first ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse" data-bs-target="#year{{ $year }}">
                                    <i class="fas fa-calendar-alt me-2"></i> Fiscal Year {{ $year }} ({{ $reports->count() }} reports)
                                </button>
                            </h2>
                            <div id="year{{ $year }}" class="accordion-collapse collapse {{ $loop->first ? 'show' : '' }}" data-bs-parent="#reportsAccordion">
                                <div class="accordion-body">
                                    <div class="list-group">
                                        @foreach($reports as $report)
                                        <a href="{{ route('report.download', $report->id) }}" class="list-group-item list-group-item-action">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div>
                                                    <h6 class="mb-1">{{ $report->title }}</h6>
                                                    <small class="text-muted">
                                                        <i class="fas fa-file-pdf text-danger"></i> {{ $report->type_label }} | 
                                                        <i class="fas fa-calendar"></i> {{ $report->report_date->format('M d, Y') }}
                                                    </small>
                                                </div>
                                                <i class="fas fa-download text-primary"></i>
                                            </div>
                                        </a>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <div class="text-center mt-4">
                        <a href="{{ route('transparency') }}" class="btn btn-primary">
                            <i class="fas fa-eye"></i> View Complete Transparency Report
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Call to Action -->
        <div class="cta-section text-center p-5 bg-primary text-white rounded">
            <h2 class="mb-3">Join Us in Making a Difference</h2>
            <p class="lead mb-4">Your support can change lives. Every donation counts.</p>
            <div class="d-flex justify-content-center gap-3 flex-wrap">
                <a href="{{ route('causes') }}" class="btn btn-light btn-lg">
                    <i class="fas fa-heart"></i> Donate to a Cause
                </a>
                <a href="{{ route('fundraisers') }}" class="btn btn-outline-light btn-lg">
                    <i class="fas fa-search"></i> Browse Fundraisers
                </a>
                @auth
                <a href="{{ route('user.fundraiser.create') }}" class="btn btn-warning btn-lg">
                    <i class="fas fa-plus"></i> Start Your Fundraiser
                </a>
                @endauth
            </div>
        </div>
    </div>
</div>

<style>
.stat-card {
    transition: transform 0.3s;
}
.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}
.trust-badge {
    transition: transform 0.3s;
}
.trust-badge:hover {
    transform: scale(1.05);
}
</style>

<script>
// Counter animation
const counters = document.querySelectorAll('.counter');
const speed = 200;

counters.forEach(counter => {
    const animate = () => {
        const value = +counter.getAttribute('data-target');
        const data = +counter.innerText;
        
        const time = value / speed;
        if (data < value) {
            counter.innerText = Math.ceil(data + time);
            setTimeout(animate, 1);
        } else {
            counter.innerText = value.toLocaleString();
        }
    };
    
    // Intersection Observer for triggering animation when in viewport
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                animate();
                observer.unobserve(entry.target);
            }
        });
    });
    
    observer.observe(counter);
});
</script>

@endsection
