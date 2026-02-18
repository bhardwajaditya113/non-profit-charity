@extends('front.layouts.app')

@section('main_content')
<div class="page-top" style="background-image: url({{ asset('uploads/banner.jpg') }})">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h2>My Fundraisers</h2>
                <div class="breadcrumb-container">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('user.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">My Fundraisers</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="page-content user-panel">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 col-md-12">
                <div class="card">
                    @include('front.layouts.user_sidebar')
                </div>
            </div>
            <div class="col-lg-9 col-md-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4>My Fundraising Campaigns</h4>
                        <a href="{{ route('user.fundraiser.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Create New
                        </a>
                    </div>
                    <div class="card-body">
                        @if($fundraisers->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Campaign</th>
                                        <th>Goal</th>
                                        <th>Raised</th>
                                        <th>Progress</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($fundraisers as $fundraiser)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if($fundraiser->featured_photo)
                                                <img src="{{ asset('uploads/'.$fundraiser->featured_photo) }}" 
                                                     alt="{{ $fundraiser->title }}" 
                                                     style="width: 60px; height: 60px; object-fit: cover;" 
                                                     class="rounded mr-3">
                                                @endif
                                                <div>
                                                    <strong>{{ Str::limit($fundraiser->title, 40) }}</strong><br>
                                                    <small class="text-muted">
                                                        Created: {{ $fundraiser->created_at->format('M d, Y') }}
                                                    </small>
                                                    @if($fundraiser->is_featured)
                                                    <span class="badge badge-warning badge-sm">Featured</span>
                                                    @endif
                                                    @if($fundraiser->is_verified)
                                                    <span class="badge badge-info badge-sm">Verified</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td>${{ number_format($fundraiser->goal_amount) }}</td>
                                        <td>
                                            <strong class="text-success">${{ number_format($fundraiser->raised_amount) }}</strong><br>
                                            <small class="text-muted">{{ $fundraiser->donors_count }} donors</small>
                                        </td>
                                        <td>
                                            <div class="progress" style="height: 20px;">
                                                <div class="progress-bar bg-success" 
                                                     style="width: {{ $fundraiser->progress_percentage }}%">
                                                    {{ number_format($fundraiser->progress_percentage, 1) }}%
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            @if($fundraiser->status == 'pending')
                                            <span class="badge badge-warning">Pending Review</span>
                                            @elseif($fundraiser->status == 'active')
                                            <span class="badge badge-success">Active</span>
                                            @elseif($fundraiser->status == 'completed')
                                            <span class="badge badge-info">Completed</span>
                                            @elseif($fundraiser->status == 'rejected')
                                            <span class="badge badge-danger">Rejected</span>
                                            @endif
                                            @if($fundraiser->end_date && \Carbon\Carbon::parse($fundraiser->end_date)->isPast())
                                            <br><small class="text-muted">Ended</small>
                                            @endif
                                        </td>
                                        <td class="text-nowrap">
                                            <a href="{{ route('fundraiser.show', $fundraiser->slug) }}" 
                                               class="btn btn-sm btn-info" 
                                               target="_blank" 
                                               title="View Public Page">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            @if($fundraiser->status != 'rejected')
                                            <a href="{{ route('user.fundraiser.edit', $fundraiser->id) }}" 
                                               class="btn btn-sm btn-primary" 
                                               title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            @endif
                                            @if($fundraiser->status == 'active' && $fundraiser->raised_amount > 0)
                                            <a href="{{ route('user.fundraiser.withdraw', $fundraiser->id) }}" 
                                               class="btn btn-sm btn-success" 
                                               title="Withdraw Funds">
                                                <i class="fas fa-dollar-sign"></i>
                                            </a>
                                            @endif
                                            @if($fundraiser->status == 'pending' || $fundraiser->status == 'rejected')
                                            <a href="{{ route('user.fundraiser.delete', $fundraiser->id) }}" 
                                               class="btn btn-sm btn-danger" 
                                               onclick="return confirm('Delete this campaign? This action cannot be undone.');" 
                                               title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="mt-3">
                            {{ $fundraisers->links() }}
                        </div>
                        @else
                        <div class="text-center py-5">
                            <i class="fas fa-heart fa-3x text-muted mb-3"></i>
                            <h4>No Fundraisers Yet</h4>
                            <p class="text-muted">You haven't created any fundraising campaigns yet.</p>
                            <a href="{{ route('user.fundraiser.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Create Your First Fundraiser
                            </a>
                        </div>
                        @endif
                    </div>
                </div>

                @if($fundraisers->count() > 0)
                <div class="card mt-4">
                    <div class="card-header">
                        <h4>Quick Stats</h4>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-md-3">
                                <div class="p-3">
                                    <h3 class="text-primary">{{ $fundraisers->count() }}</h3>
                                    <p class="text-muted mb-0">Total Campaigns</p>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="p-3">
                                    <h3 class="text-success">${{ number_format($fundraisers->sum('raised_amount')) }}</h3>
                                    <p class="text-muted mb-0">Total Raised</p>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="p-3">
                                    <h3 class="text-info">{{ $fundraisers->sum('donors_count') }}</h3>
                                    <p class="text-muted mb-0">Total Donors</p>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="p-3">
                                    <h3 class="text-warning">{{ $fundraisers->where('status', 'active')->count() }}</h3>
                                    <p class="text-muted mb-0">Active Campaigns</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
