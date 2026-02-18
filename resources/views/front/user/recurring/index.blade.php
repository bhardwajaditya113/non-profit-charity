@extends('front.layouts.app')

@section('main_content')
<div class="page-top" style="background-image: url({{ asset('uploads/banner.jpg') }})">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h2>My Recurring Donations</h2>
                <div class="breadcrumb-container">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('user.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Recurring Donations</li>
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
                <!-- Summary Cards -->
                <div class="row">
                    <div class="col-md-4">
                        <div class="card text-center">
                            <div class="card-body">
                                <i class="fas fa-sync-alt fa-3x text-primary mb-3"></i>
                                <h5>Active Subscriptions</h5>
                                <h3 class="text-primary">{{ $subscriptions->where('status', 'active')->count() }}</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card text-center">
                            <div class="card-body">
                                <i class="fas fa-dollar-sign fa-3x text-success mb-3"></i>
                                <h5>Monthly Giving</h5>
                                <h3 class="text-success">
                                    ₹{{ number_format($subscriptions->where('status', 'active')->where('interval', 'monthly')->sum('amount')) }}
                                </h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card text-center">
                            <div class="card-body">
                                <i class="fas fa-heart fa-3x text-danger mb-3"></i>
                                <h5>Total Donated</h5>
                                <h3 class="text-danger">₹{{ number_format($total_donated) }}</h3>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Subscriptions List -->
                <div class="card mt-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4>Your Subscriptions</h4>
                        <a href="{{ route('recurring.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> New Subscription
                        </a>
                    </div>
                    <div class="card-body">
                        @if($subscriptions->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Cause</th>
                                        <th>Amount</th>
                                        <th>Frequency</th>
                                        <th>Next Billing</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($subscriptions as $subscription)
                                    <tr>
                                        <td>
                                            @if($subscription->donatable)
                                            <strong>{{ $subscription->donatable->name ?? $subscription->donatable->title }}</strong>
                                            @else
                                            <strong>General Donation</strong>
                                            @endif
                                            <br>
                                            <small class="text-muted">
                                                Started: {{ $subscription->created_at->format('M d, Y') }}
                                            </small>
                                        </td>
                                        <td>
                                            <strong class="text-success">₹{{ number_format($subscription->amount) }}</strong>
                                        </td>
                                        <td>
                                            <span class="badge badge-info">
                                                {{ ucfirst($subscription->interval) }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($subscription->status == 'active')
                                            {{ $subscription->next_billing_date ? \Carbon\Carbon::parse($subscription->next_billing_date)->format('M d, Y') : 'N/A' }}
                                            @else
                                            <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($subscription->status == 'active')
                                            <span class="badge badge-success">Active</span>
                                            @elseif($subscription->status == 'paused')
                                            <span class="badge badge-warning">Paused</span>
                                            @elseif($subscription->status == 'cancelled')
                                            <span class="badge badge-danger">Cancelled</span>
                                            @endif
                                        </td>
                                        <td class="text-nowrap">
                                            <button type="button" 
                                                    class="btn btn-sm btn-info" 
                                                    data-toggle="modal" 
                                                    data-target="#viewModal{{ $subscription->id }}">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            
                                            @if($subscription->status == 'active')
                                            <a href="{{ route('user.recurring.pause', $subscription->id) }}" 
                                               class="btn btn-sm btn-warning" 
                                               onclick="return confirm('Pause this subscription?');">
                                                <i class="fas fa-pause"></i>
                                            </a>
                                            @elseif($subscription->status == 'paused')
                                            <a href="{{ route('user.recurring.resume', $subscription->id) }}" 
                                               class="btn btn-sm btn-success" 
                                               onclick="return confirm('Resume this subscription?');">
                                                <i class="fas fa-play"></i>
                                            </a>
                                            @endif
                                            
                                            @if($subscription->status != 'cancelled')
                                            <a href="{{ route('user.recurring.cancel', $subscription->id) }}" 
                                               class="btn btn-sm btn-danger" 
                                               onclick="return confirm('Cancel this subscription? This action cannot be undone.');">
                                                <i class="fas fa-times"></i>
                                            </a>
                                            @endif
                                        </td>
                                    </tr>

                                    <!-- View Modal -->
                                    <div class="modal fade" id="viewModal{{ $subscription->id }}" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Subscription Details</h5>
                                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                </div>
                                                <div class="modal-body">
                                                    <table class="table table-bordered">
                                                        <tr>
                                                            <th>Subscription ID</th>
                                                            <td><code>{{ $subscription->stripe_subscription_id ?? 'N/A' }}</code></td>
                                                        </tr>
                                                        <tr>
                                                            <th>Amount</th>
                                                            <td>₹{{ number_format($subscription->amount) }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>Frequency</th>
                                                            <td>{{ ucfirst($subscription->interval) }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>Started On</th>
                                                            <td>{{ $subscription->created_at->format('M d, Y h:i A') }}</td>
                                                        </tr>
                                                        @if($subscription->next_billing_date)
                                                        <tr>
                                                            <th>Next Billing</th>
                                                            <td>{{ \Carbon\Carbon::parse($subscription->next_billing_date)->format('M d, Y') }}</td>
                                                        </tr>
                                                        @endif
                                                        <tr>
                                                            <th>Status</th>
                                                            <td>
                                                                @if($subscription->status == 'active')
                                                                <span class="badge badge-success">Active</span>
                                                                @elseif($subscription->status == 'paused')
                                                                <span class="badge badge-warning">Paused</span>
                                                                @elseif($subscription->status == 'cancelled')
                                                                <span class="badge badge-danger">Cancelled</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        @if($subscription->cancelled_at)
                                                        <tr>
                                                            <th>Cancelled On</th>
                                                            <td>{{ \Carbon\Carbon::parse($subscription->cancelled_at)->format('M d, Y h:i A') }}</td>
                                                        </tr>
                                                        @endif
                                                    </table>

                                                    <h6 class="mt-3">Donation History</h6>
                                                    @if($subscription->donations && $subscription->donations->count() > 0)
                                                    <div class="table-responsive">
                                                        <table class="table table-sm">
                                                            <thead>
                                                                <tr>
                                                                    <th>Date</th>
                                                                    <th>Amount</th>
                                                                    <th>Status</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @foreach($subscription->donations->take(5) as $donation)
                                                                <tr>
                                                                    <td>{{ $donation->created_at->format('M d, Y') }}</td>
                                                                    <td>₹{{ number_format($donation->amount) }}</td>
                                                                    <td><span class="badge badge-success">Paid</span></td>
                                                                </tr>
                                                                @endforeach
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                    @else
                                                    <p class="text-muted">No donation history yet.</p>
                                                    @endif
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @else
                        <div class="text-center py-5">
                            <i class="fas fa-calendar-alt fa-3x text-muted mb-3"></i>
                            <h4>No Recurring Donations Yet</h4>
                            <p class="text-muted">You haven't set up any monthly giving subscriptions.</p>
                            <a href="{{ route('recurring.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Start Monthly Giving
                            </a>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Benefits Info -->
                @if($subscriptions->count() == 0)
                <div class="card mt-4">
                    <div class="card-header bg-light">
                        <h4>Why Become a Monthly Donor?</h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <ul class="list-unstyled">
                                    <li class="mb-2"><i class="fas fa-check text-success"></i> Provide sustainable support</li>
                                    <li class="mb-2"><i class="fas fa-check text-success"></i> Automatic monthly donations</li>
                                    <li class="mb-2"><i class="fas fa-check text-success"></i> Flexible - pause or cancel anytime</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <ul class="list-unstyled">
                                    <li class="mb-2"><i class="fas fa-check text-success"></i> Track your cumulative impact</li>
                                    <li class="mb-2"><i class="fas fa-check text-success"></i> Exclusive updates from programs</li>
                                    <li class="mb-2"><i class="fas fa-check text-success"></i> Make a lasting difference</li>
                                </ul>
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
