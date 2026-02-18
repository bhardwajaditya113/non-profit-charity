@extends('admin.layouts.app')

@section('main_content')
<div class="main-content">
    <section class="section">
        <div class="section-header justify-content-between">
            <h1>Fundraiser Details</h1>
            <div class="ml-auto">
                <a href="{{ route('admin.fundraiser.index') }}" class="btn btn-primary">
                    <i class="fas fa-arrow-left"></i> Back to List
                </a>
            </div>
        </div>
        <div class="section-body">
            <div class="row">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header">
                            <h4>Campaign Information</h4>
                        </div>
                        <div class="card-body">
                            <div class="row mb-3">
                                <div class="col-md-12">
                                    @if($fundraiser->featured_photo)
                                    <img src="{{ asset('uploads/'.$fundraiser->featured_photo) }}" 
                                         class="img-fluid rounded" alt="{{ $fundraiser->title }}">
                                    @endif
                                </div>
                            </div>
                            
                            <h3>{{ $fundraiser->title }}</h3>
                            
                            <div class="mb-3">
                                @if($fundraiser->is_featured)
                                <span class="badge badge-warning">Featured</span>
                                @endif
                                @if($fundraiser->is_verified)
                                <span class="badge badge-info">Verified</span>
                                @endif
                                @if($fundraiser->is_urgent)
                                <span class="badge badge-danger">Urgent</span>
                                @endif
                                <span class="badge badge-{{ $fundraiser->status == 'active' ? 'success' : ($fundraiser->status == 'pending' ? 'warning' : 'secondary') }}">
                                    {{ ucfirst($fundraiser->status) }}
                                </span>
                            </div>

                            <div class="table-responsive mb-3">
                                <table class="table table-bordered">
                                    <tr>
                                        <th width="200">Category</th>
                                        <td>{{ $fundraiser->category->name ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Goal Amount</th>
                                        <td>${{ number_format($fundraiser->goal_amount, 2) }}</td>
                                    </tr>
                                    <tr>
                                        <th>Raised Amount</th>
                                        <td>${{ number_format($fundraiser->raised_amount, 2) }}</td>
                                    </tr>
                                    <tr>
                                        <th>Progress</th>
                                        <td>
                                            <div class="progress" style="height: 25px;">
                                                <div class="progress-bar bg-success" role="progressbar" 
                                                     style="width: {{ $fundraiser->progress_percentage }}%">
                                                    {{ number_format($fundraiser->progress_percentage, 1) }}%
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Donors Count</th>
                                        <td>{{ $fundraiser->donors_count }}</td>
                                    </tr>
                                    <tr>
                                        <th>Location</th>
                                        <td>{{ $fundraiser->city }}, {{ $fundraiser->state }}, {{ $fundraiser->country }}</td>
                                    </tr>
                                    <tr>
                                        <th>Start Date</th>
                                        <td>{{ $fundraiser->start_date ? \Carbon\Carbon::parse($fundraiser->start_date)->format('M d, Y') : 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th>End Date</th>
                                        <td>{{ $fundraiser->end_date ? \Carbon\Carbon::parse($fundraiser->end_date)->format('M d, Y') : 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Status</th>
                                        <td>
                                            @if($fundraiser->end_date && \Carbon\Carbon::parse($fundraiser->end_date)->isPast())
                                            <span class="text-danger">Campaign Ended</span>
                                            @else
                                            <span class="text-success">Active</span>
                                            @endif
                                        </td>
                                    </tr>
                                </table>
                            </div>

                            <h5>Story</h5>
                            <div class="mb-3">
                                {!! nl2br(e($fundraiser->story)) !!}
                            </div>

                            @if($fundraiser->beneficiary_name)
                            <h5>Beneficiary Information</h5>
                            <div class="table-responsive mb-3">
                                <table class="table table-bordered">
                                    <tr>
                                        <th width="200">Name</th>
                                        <td>{{ $fundraiser->beneficiary_name }}</td>
                                    </tr>
                                    <tr>
                                        <th>Relationship</th>
                                        <td>{{ $fundraiser->beneficiary_relationship }}</td>
                                    </tr>
                                    <tr>
                                        <th>Contact</th>
                                        <td>
                                            @if($fundraiser->beneficiary_phone)
                                            Phone: {{ $fundraiser->beneficiary_phone }}<br>
                                            @endif
                                            @if($fundraiser->beneficiary_email)
                                            Email: {{ $fundraiser->beneficiary_email }}
                                            @endif
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            @endif

                            @if($fundraiser->bank_account_name)
                            <h5>Bank Details</h5>
                            <div class="table-responsive mb-3">
                                <table class="table table-bordered">
                                    <tr>
                                        <th width="200">Account Name</th>
                                        <td>{{ $fundraiser->bank_account_name }}</td>
                                    </tr>
                                    <tr>
                                        <th>Bank Name</th>
                                        <td>{{ $fundraiser->bank_name }}</td>
                                    </tr>
                                    <tr>
                                        <th>Account Number</th>
                                        <td>{{ $fundraiser->bank_account_number }}</td>
                                    </tr>
                                    <tr>
                                        <th>Routing Number</th>
                                        <td>{{ $fundraiser->bank_routing_number }}</td>
                                    </tr>
                                </table>
                            </div>
                            @endif

                            @if($fundraiser->photos->count() > 0)
                            <h5>Additional Photos</h5>
                            <div class="row">
                                @foreach($fundraiser->photos as $photo)
                                <div class="col-md-4 mb-3">
                                    <img src="{{ asset('uploads/'.$photo->photo_path) }}" class="img-fluid rounded" alt="Photo">
                                </div>
                                @endforeach
                            </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h4>Creator Information</h4>
                        </div>
                        <div class="card-body">
                            <table class="table table-bordered">
                                <tr>
                                    <th>Name</th>
                                    <td>{{ $fundraiser->user->name }}</td>
                                </tr>
                                <tr>
                                    <th>Email</th>
                                    <td>{{ $fundraiser->user->email }}</td>
                                </tr>
                                <tr>
                                    <th>Member Since</th>
                                    <td>{{ $fundraiser->user->created_at->format('M d, Y') }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    @if($fundraiser->status == 'pending')
                    <div class="card">
                        <div class="card-header bg-warning">
                            <h4 class="text-white">Review Actions</h4>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="{{ route('admin.fundraiser.approve', $fundraiser->id) }}">
                                @csrf
                                <button type="submit" class="btn btn-success btn-block mb-2">
                                    <i class="fas fa-check"></i> Approve Fundraiser
                                </button>
                            </form>
                            
                            <form method="POST" action="{{ route('admin.fundraiser.reject', $fundraiser->id) }}">
                                @csrf
                                <div class="form-group">
                                    <label>Rejection Reason</label>
                                    <textarea name="rejection_reason" class="form-control" rows="3" required></textarea>
                                </div>
                                <button type="submit" class="btn btn-danger btn-block">
                                    <i class="fas fa-times"></i> Reject Fundraiser
                                </button>
                            </form>
                        </div>
                    </div>
                    @endif

                    @if($fundraiser->status == 'active')
                    <div class="card">
                        <div class="card-header">
                            <h4>Quick Actions</h4>
                        </div>
                        <div class="card-body">
                            <a href="{{ route('admin.fundraiser.toggleFeature', $fundraiser->id) }}" 
                               class="btn btn-warning btn-block mb-2">
                                <i class="fas fa-star"></i> {{ $fundraiser->is_featured ? 'Remove from Featured' : 'Mark as Featured' }}
                            </a>
                            
                            <a href="{{ route('admin.fundraiser.verify', $fundraiser->id) }}" 
                               class="btn btn-info btn-block mb-2">
                                <i class="fas fa-shield-alt"></i> {{ $fundraiser->is_verified ? 'Unverify' : 'Mark as Verified' }}
                            </a>
                            
                            <a href="{{ route('admin.fundraiser.toggleUrgent', $fundraiser->id) }}" 
                               class="btn btn-danger btn-block mb-2">
                                <i class="fas fa-exclamation-triangle"></i> {{ $fundraiser->is_urgent ? 'Remove Urgent' : 'Mark as Urgent' }}
                            </a>
                        </div>
                    </div>
                    @endif

                    <div class="card">
                        <div class="card-header">
                            <h4>Recent Donations</h4>
                        </div>
                        <div class="card-body">
                            @forelse($fundraiser->donations->take(5) as $donation)
                            <div class="media mb-3">
                                <div class="media-body">
                                    <h6 class="mt-0">{{ $donation->donor_name ?? 'Anonymous' }}</h6>
                                    <p class="mb-0 text-success">${{ number_format($donation->amount, 2) }}</p>
                                    <small class="text-muted">{{ $donation->created_at->diffForHumans() }}</small>
                                </div>
                            </div>
                            @empty
                            <p class="text-muted">No donations yet</p>
                            @endforelse
                            
                            <a href="{{ route('admin.fundraiser.donations', $fundraiser->id) }}" class="btn btn-primary btn-sm btn-block mt-3">
                                View All Donations
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
