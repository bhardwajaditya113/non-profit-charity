@extends('front.layouts.app')

@section('main_content')
<div class="page-top" style="background-image: url({{ asset('uploads/'.$global_setting_data->banner) }})">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h2>Fundraisers</h2>
                <div class="breadcrumb-container">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                        <li class="breadcrumb-item active">Fundraisers</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="fundraiser pt_70 pb_70">
    <div class="container">
        <div class="row g-4">
            <!-- Sidebar -->
            <div class="col-lg-3 col-md-4">
                <div class="sidebar">
                    <!-- Search -->
                    <div class="widget mb-4">
                        <h4>Search Fundraisers</h4>
                        <form action="{{ route('fundraisers') }}" method="GET">
                            <div class="input-group">
                                <input type="text" class="form-control" name="search" placeholder="Search..." value="{{ request('search') }}">
                                <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i></button>
                            </div>
                        </form>
                    </div>

                    <!-- Categories -->
                    <div class="widget mb-4">
                        <h4>Categories</h4>
                        <ul class="list-group">
                            <li class="list-group-item d-flex justify-content-between align-items-center {{ !request('category') ? 'active' : '' }}">
                                <a href="{{ route('fundraisers') }}">All Categories</a>
                            </li>
                            @foreach($categories as $category)
                            <li class="list-group-item d-flex justify-content-between align-items-center {{ request('category') == $category->slug ? 'active' : '' }}">
                                <a href="{{ route('fundraisers', ['category' => $category->slug]) }}">
                                    @if($category->icon)
                                    <i class="{{ $category->icon }}"></i>
                                    @endif
                                    {{ $category->name }}
                                </a>
                                <span class="badge bg-primary rounded-pill">{{ $category->fundraiser_count }}</span>
                            </li>
                            @endforeach
                        </ul>
                    </div>

                    <!-- Sort -->
                    <div class="widget mb-4">
                        <h4>Sort By</h4>
                        <select class="form-select" onchange="window.location.href=this.value">
                            <option value="{{ route('fundraisers', array_merge(request()->except('sort'), ['sort' => 'recent'])) }}" {{ request('sort', 'recent') == 'recent' ? 'selected' : '' }}>Most Recent</option>
                            <option value="{{ route('fundraisers', array_merge(request()->except('sort'), ['sort' => 'most_funded'])) }}" {{ request('sort') == 'most_funded' ? 'selected' : '' }}>Most Funded</option>
                            <option value="{{ route('fundraisers', array_merge(request()->except('sort'), ['sort' => 'ending_soon'])) }}" {{ request('sort') == 'ending_soon' ? 'selected' : '' }}>Ending Soon</option>
                            <option value="{{ route('fundraisers', array_merge(request()->except('sort'), ['sort' => 'urgent'])) }}" {{ request('sort') == 'urgent' ? 'selected' : '' }}>Urgent</option>
                        </select>
                    </div>

                    <!-- Featured Fundraisers -->
                    @if($featuredFundraisers->count() > 0)
                    <div class="widget mb-4">
                        <h4>Featured</h4>
                        @foreach($featuredFundraisers as $featured)
                        <div class="featured-item mb-3">
                            <div class="row">
                                <div class="col-5">
                                    <img src="{{ $featured->featured_photo_url }}" alt="{{ $featured->title }}" class="img-fluid rounded">
                                </div>
                                <div class="col-7">
                                    <a href="{{ route('fundraiser.show', $featured->slug) }}" class="fw-bold small">{{ Str::limit($featured->title, 40) }}</a>
                                    <div class="small text-muted">
                                        <i class="fas fa-fire text-danger"></i> {{ $featured->progress_percentage }}% funded
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @endif
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-lg-9 col-md-8">
                <!-- Stats Bar -->
                <div class="stats-bar mb-4 p-4 bg-light rounded shadow-sm">
                    <div class="row text-center g-3">
                        <div class="col-md-3">
                            <h5>{{ $fundraisers->total() }}</h5>
                            <p class="text-muted mb-0">Total Fundraisers</p>
                        </div>
                        <div class="col-md-3">
                            <h5>₹{{ number_format(App\Models\Fundraiser::where('status', 'active')->sum('raised_amount'), 0) }}</h5>
                            <p class="text-muted mb-0">Total Raised</p>
                        </div>
                        <div class="col-md-3">
                            <h5>{{ App\Models\FundraiserDonation::where('payment_status', 'completed')->distinct('donor_email')->count() }}</h5>
                            <p class="text-muted mb-0">Total Donors</p>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ auth()->check() ? route('user.fundraiser.create') : route('login') }}" class="btn btn-success btn-sm">
                                <i class="fas fa-plus"></i> Start Fundraiser
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Fundraisers Grid -->
                @if($fundraisers->count() > 0)
                <div class="row g-4">
                    @foreach($fundraisers as $item)
                    <div class="col-lg-4 col-md-6">
                        <div class="card h-100 fundraiser-card">
                            <!-- Badges -->
                            @if($item->is_featured || $item->is_urgent || $item->is_verified)
                            <div class="position-absolute top-0 start-0 p-2" style="z-index: 10;">
                                @if($item->is_urgent)
                                <span class="badge bg-danger mb-1"><i class="fas fa-fire"></i> Urgent</span>
                                @endif
                                @if($item->is_featured)
                                <span class="badge bg-warning text-dark mb-1"><i class="fas fa-star"></i> Featured</span>
                                @endif
                                @if($item->is_verified)
                                <span class="badge bg-success mb-1"><i class="fas fa-check-circle"></i> Verified</span>
                                @endif
                            </div>
                            @endif

                            <!-- Image -->
                            <div class="photo position-relative">
                                <img src="{{ $item->featured_photo_url }}" class="card-img-top" alt="{{ $item->title }}" style="height: 200px; object-fit: cover;">
                                @if($item->category)
                                <div class="position-absolute bottom-0 end-0 m-2">
                                    <span class="badge" style="background-color: {{ $item->category->color ?? '#6c757d' }}">
                                        @if($item->category->icon)
                                        <i class="{{ $item->category->icon }}"></i>
                                        @endif
                                        {{ $item->category->name }}
                                    </span>
                                </div>
                                @endif
                            </div>

                            <div class="card-body">
                                <!-- Organizer -->
                                <div class="d-flex align-items-center mb-2">
                                    <img src="{{ $item->user->photo ? asset('uploads/'.$item->user->photo) : asset('uploads/default-user.png') }}" 
                                         alt="{{ $item->user->name }}" 
                                         class="rounded-circle me-2" 
                                         style="width: 30px; height: 30px; object-fit: cover;">
                                    <small class="text-muted">by {{ $item->user->name }}</small>
                                </div>

                                <!-- Title -->
                                <h5 class="card-title">
                                    <a href="{{ route('fundraiser.show', $item->slug) }}" class="text-decoration-none">
                                        {{ Str::limit($item->title, 60) }}
                                    </a>
                                </h5>

                                <!-- Short Description -->
                                <p class="card-text text-muted small">
                                    {{ Str::limit($item->short_description, 100) }}
                                </p>

                                <!-- Progress Bar -->
                                @php
                                    $percentage = $item->progress_percentage;
                                @endphp
                                <div class="progress mb-2" style="height: 8px;">
                                    <div class="progress-bar bg-success" role="progressbar" 
                                         style="width: {{ $percentage }}%" 
                                         aria-valuenow="{{ $percentage }}" 
                                         aria-valuemin="0" 
                                         aria-valuemax="100">
                                    </div>
                                </div>

                                <!-- Stats -->
                                <div class="d-flex justify-content-between mb-2">
                                    <div>
                                        <strong>₹{{ number_format($item->raised_amount, 0) }}</strong>
                                        <small class="text-muted">raised of ₹{{ number_format($item->goal_amount, 0) }}</small>
                                    </div>
                                    <div class="text-end">
                                        <strong>{{ $percentage }}%</strong>
                                    </div>
                                </div>

                                <!-- Meta Info -->
                                <div class="d-flex justify-content-between text-muted small">
                                    <span>
                                        <i class="fas fa-users"></i> {{ $item->donors_count }} donors
                                    </span>
                                    @if($item->end_date)
                                    <span>
                                        <i class="fas fa-clock"></i> 
                                        @if($item->is_expired)
                                        Ended
                                        @else
                                        {{ $item->days_left }} days left
                                        @endif
                                    </span>
                                    @endif
                                </div>

                                <!-- Location -->
                                @if($item->location)
                                <div class="mt-2 text-muted small">
                                    <i class="fas fa-map-marker-alt"></i> {{ $item->city }}, {{ $item->state }}
                                </div>
                                @endif
                            </div>

                            <!-- Card Footer -->
                            <div class="card-footer bg-transparent">
                                <div class="d-grid">
                                    <a href="{{ route('fundraiser.show', $item->slug) }}" class="btn btn-primary btn-sm">
                                        View Details & Donate <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-4">
                    {{ $fundraisers->links() }}
                </div>
                @else
                <div class="alert alert-info text-center">
                    <i class="fas fa-info-circle fa-3x mb-3"></i>
                    <h4>No fundraisers found</h4>
                    <p>Try adjusting your filters or search criteria.</p>
                    @auth
                    <a href="{{ route('user.fundraiser.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Start Your First Fundraiser
                    </a>
                    @endauth
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
.fundraiser-card {
    transition: transform 0.3s, box-shadow 0.3s;
}
.fundraiser-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.1);
}
.widget h4 {
    font-size: 18px;
    margin-bottom: 15px;
    border-bottom: 2px solid #007bff;
    padding-bottom: 10px;
}
.list-group-item a {
    color: inherit;
    text-decoration: none;
}
.list-group-item.active {
    background-color: #007bff;
    border-color: #007bff;
}
.list-group-item.active a {
    color: white;
}
</style>

@endsection
