@extends('front.layouts.app')

@section('main_content')
<div class="page-top" style="background-image: url({{ asset('uploads/'.$global_setting_data->banner) }})">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h2>{{ $fundraiser->title }}</h2>
                <div class="breadcrumb-container">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('fundraisers') }}">Fundraisers</a></li>
                        <li class="breadcrumb-item active">{{ Str::limit($fundraiser->title, 50) }}</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="fundraiser-detail pt_50 pb_70">
    <div class="container">
        <div class="row">
            <!-- Main Content -->
            <div class="col-lg-8">
                <!-- Badges -->
                <div class="mb-3">
                    @if($fundraiser->is_verified)
                    <span class="badge bg-success"><i class="fas fa-check-circle"></i> Verified Campaign</span>
                    @endif
                    @if($fundraiser->is_urgent)
                    <span class="badge bg-danger"><i class="fas fa-fire"></i> Urgent</span>
                    @endif
                    @if($fundraiser->is_featured)
                    <span class="badge bg-warning text-dark"><i class="fas fa-star"></i> Featured</span>
                    @endif
                    <span class="badge bg-info">{{ $fundraiser->category->name }}</span>
                </div>

                <!-- Main Image -->
                <div class="main-image mb-4">
                    <img src="{{ $fundraiser->featured_photo_url }}" alt="{{ $fundraiser->title }}" class="img-fluid rounded" style="width: 100%; height: 400px; object-fit: cover;">
                </div>

                <!-- Image Gallery -->
                @if($fundraiser->photos->count() > 0)
                <div class="photo-gallery mb-4">
                    <div class="row g-2">
                        @foreach($fundraiser->photos->take(4) as $photo)
                        <div class="col-3">
                            <img src="{{ $photo->photo_url }}" alt="{{ $photo->caption }}" class="img-fluid rounded" style="height: 100px; width: 100%; object-fit: cover;" data-bs-toggle="modal" data-bs-target="#photoModal{{ $photo->id }}">
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Tabs Navigation -->
                <ul class="nav nav-tabs mb-4" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="story-tab" data-bs-toggle="tab" data-bs-target="#story" type="button" role="tab">
                            <i class="fas fa-book"></i> Story
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="updates-tab" data-bs-toggle="tab" data-bs-target="#updates" type="button" role="tab">
                            <i class="fas fa-bell"></i> Updates ({{ $fundraiser->updates->count() }})
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="donors-tab" data-bs-toggle="tab" data-bs-target="#donors" type="button" role="tab">
                            <i class="fas fa-users"></i> Donors ({{ $fundraiser->donors_count }})
                        </button>
                    </li>
                </ul>

                <!-- Tabs Content -->
                <div class="tab-content">
                    <!-- Story Tab -->
                    <div class="tab-pane fade show active" id="story" role="tabpanel">
                        <div class="story-content">
                            <h3>About this fundraiser</h3>
                            <div class="content-text">
                                {!! nl2br(e($fundraiser->description)) !!}
                            </div>

                            @if($fundraiser->beneficiary_name)
                            <div class="beneficiary-info mt-4 p-4 bg-light rounded">
                                <h5><i class="fas fa-user"></i> Beneficiary Information</h5>
                                <div class="row mt-3">
                                    @if($fundraiser->beneficiary_photo)
                                    <div class="col-md-3">
                                        <img src="{{ asset('uploads/fundraisers/'.$fundraiser->beneficiary_photo) }}" alt="{{ $fundraiser->beneficiary_name }}" class="img-fluid rounded">
                                    </div>
                                    @endif
                                    <div class="col-md-9">
                                        <p><strong>Name:</strong> {{ $fundraiser->beneficiary_name }}</p>
                                        <p><strong>Relation:</strong> {{ $fundraiser->beneficiary_relation }}</p>
                                        <p><strong>Location:</strong> {{ $fundraiser->location }}, {{ $fundraiser->city }}, {{ $fundraiser->state }}</p>
                                    </div>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>

                    <!-- Updates Tab -->
                    <div class="tab-pane fade" id="updates" role="tabpanel">
                        @if($fundraiser->updates->count() > 0)
                            @foreach($fundraiser->updates as $update)
                            <div class="update-item mb-4 p-3 border rounded">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h5>{{ $update->title }}</h5>
                                    <small class="text-muted">{{ $update->created_at->diffForHumans() }}</small>
                                </div>
                                @if($update->photo)
                                <img src="{{ $update->photo_url }}" alt="{{ $update->title }}" class="img-fluid rounded mb-3" style="max-height: 300px;">
                                @endif
                                <p>{{ $update->content }}</p>
                            </div>
                            @endforeach
                        @else
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> No updates posted yet. Check back later!
                        </div>
                        @endif
                    </div>

                    <!-- Donors Tab -->
                    <div class="tab-pane fade" id="donors" role="tabpanel">
                        @if($fundraiser->donations->count() > 0)
                        <div class="donors-list">
                            <!-- Top Donors -->
                            @if($topDonors->count() > 0)
                            <div class="mb-4">
                                <h5 class="mb-3"><i class="fas fa-trophy text-warning"></i> Top Donors</h5>
                                @foreach($topDonors as $donor)
                                <div class="donor-item d-flex justify-content-between align-items-center mb-3 p-3 bg-light rounded">
                                    <div class="d-flex align-items-center">
                                        <div class="donor-avatar me-3">
                                            <i class="fas fa-user-circle fa-2x text-primary"></i>
                                        </div>
                                        <div>
                                            <strong>{{ $donor->display_name }}</strong>
                                            @if($donor->message)
                                            <p class="mb-0 text-muted small">{{ Str::limit($donor->message, 100) }}</p>
                                            @endif
                                            <small class="text-muted">{{ $donor->created_at->diffForHumans() }}</small>
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <h5 class="mb-0 text-success">{{ $donor->formatted_amount }}</h5>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            @endif

                            <!-- Recent Donors -->
                            <h5 class="mb-3"><i class="fas fa-heart text-danger"></i> Recent Supporters</h5>
                            @foreach($fundraiser->donations as $donation)
                            <div class="donor-item d-flex justify-content-between align-items-center mb-3 p-2 border-bottom">
                                <div>
                                    <strong>{{ $donation->display_name }}</strong>
                                    <br>
                                    <small class="text-muted">{{ $donation->created_at->diffForHumans() }}</small>
                                </div>
                                <div>
                                    <strong class="text-success">{{ $donation->formatted_amount }}</strong>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @else
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> Be the first to support this campaign!
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Organizer Info -->
                <div class="organizer-info mt-5 p-4 border rounded">
                    <h5 class="mb-3"><i class="fas fa-user-shield"></i> Organizer</h5>
                    <div class="d-flex align-items-center">
                        <img src="{{ $fundraiser->user->photo ? asset('uploads/'.$fundraiser->user->photo) : asset('uploads/default-user.png') }}" 
                             alt="{{ $fundraiser->user->name }}" 
                             class="rounded-circle me-3" 
                             style="width: 60px; height: 60px; object-fit: cover;">
                        <div>
                            <h6 class="mb-1">{{ $fundraiser->user->name }}</h6>
                            <p class="mb-0 text-muted">Organizer</p>
                            <small class="text-muted">Member since {{ $fundraiser->user->created_at->format('M Y') }}</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <div class="sidebar sticky-top" style="top: 100px;">
                    <!-- Donation Card -->
                    <div class="card mb-4">
                        <div class="card-body">
                            <!-- Progress -->
                            <div class="mb-3">
                                <h3 class="text-success mb-2">₹{{ number_format($fundraiser->raised_amount, 0) }}</h3>
                                <p class="text-muted mb-2">raised of ₹{{ number_format($fundraiser->goal_amount, 0) }} goal</p>
                                
                                <div class="progress mb-2" style="height: 15px;">
                                    <div class="progress-bar bg-success" role="progressbar" 
                                         style="width: {{ $fundraiser->progress_percentage }}%" 
                                         aria-valuenow="{{ $fundraiser->progress_percentage }}" 
                                         aria-valuemin="0" 
                                         aria-valuemax="100">
                                         {{ $fundraiser->progress_percentage }}%
                                    </div>
                                </div>
                            </div>

                            <!-- Stats -->
                            <div class="stats mb-3">
                                <div class="d-flex justify-content-between mb-2">
                                    <span><i class="fas fa-users text-primary"></i> {{ $fundraiser->donors_count }} donors</span>
                                    <span><i class="fas fa-share-alt text-info"></i> {{ $fundraiser->shares_count }} shares</span>
                                </div>
                                @if($fundraiser->end_date)
                                <div>
                                    <i class="fas fa-clock text-warning"></i> 
                                    @if($fundraiser->is_expired)
                                    <span class="text-danger">Campaign ended</span>
                                    @else
                                    <strong>{{ $fundraiser->days_left }}</strong> days left
                                    @endif
                                </div>
                                @endif
                            </div>

                            <!-- Donate Button -->
                            @if(!$fundraiser->is_expired && $fundraiser->status == 'active')
                            <div class="d-grid mb-3">
                                <a href="{{ route('fundraiser.donate', $fundraiser->slug) }}" class="btn btn-success btn-lg">
                                    <i class="fas fa-heart"></i> Donate Now
                                </a>
                            </div>
                            @endif

                            <!-- Share Buttons -->
                            <div class="share-buttons">
                                <p class="mb-2"><strong>Share this fundraiser:</strong></p>
                                <div class="d-flex gap-2">
                                    <button class="btn btn-primary btn-sm flex-fill share-btn" data-platform="facebook">
                                        <i class="fab fa-facebook-f"></i>
                                    </button>
                                    <button class="btn btn-info btn-sm flex-fill share-btn" data-platform="twitter">
                                        <i class="fab fa-twitter"></i>
                                    </button>
                                    <button class="btn btn-success btn-sm flex-fill share-btn" data-platform="whatsapp">
                                        <i class="fab fa-whatsapp"></i>
                                    </button>
                                    <button class="btn btn-secondary btn-sm flex-fill" onclick="copyToClipboard('{{ $fundraiser->share_url }}')">
                                        <i class="fas fa-link"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Related Fundraisers -->
                    @if($relatedFundraisers->count() > 0)
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Similar Fundraisers</h5>
                        </div>
                        <div class="card-body p-0">
                            @foreach($relatedFundraisers as $related)
                            <div class="related-item p-3 border-bottom">
                                <a href="{{ route('fundraiser.show', $related->slug) }}" class="text-decoration-none">
                                    <div class="row">
                                        <div class="col-4">
                                            <img src="{{ $related->featured_photo_url }}" alt="{{ $related->title }}" class="img-fluid rounded">
                                        </div>
                                        <div class="col-8">
                                            <h6 class="mb-1">{{ Str::limit($related->title, 50) }}</h6>
                                            <small class="text-muted">{{ $related->progress_percentage }}% funded</small>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.sticky-top {
    position: sticky;
}
.story-content {
    font-size: 16px;
    line-height: 1.8;
}
.share-btn:hover {
    transform: scale(1.05);
}
</style>

<script>
// Share functionality
document.querySelectorAll('.share-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const platform = this.dataset.platform;
        const url = encodeURIComponent('{{ $fundraiser->share_url }}');
        const title = encodeURIComponent('{{ $fundraiser->title }}');
        
        let shareUrl = '';
        if(platform === 'facebook') {
            shareUrl = `https://www.facebook.com/sharer/sharer.php?u=${url}`;
        } else if(platform === 'twitter') {
            shareUrl = `https://twitter.com/intent/tweet?url=${url}&text=${title}`;
        } else if(platform === 'whatsapp') {
            shareUrl = `https://wa.me/?text=${title}%20${url}`;
        }
        
        if(shareUrl) {
            window.open(shareUrl, '_blank', 'width=600,height=400');
            
            // Track share
            fetch('{{ route("fundraiser.share", $fundraiser->id) }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                }
            });
        }
    });
});

function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(() => {
        alert('Link copied to clipboard!');
    });
}
</script>

@endsection
