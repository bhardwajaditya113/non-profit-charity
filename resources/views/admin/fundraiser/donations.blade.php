@extends('admin.layouts.app')

@section('main_content')
<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Fundraiser Donations</h1>
        </div>
        <div class="section-body">
            <div class="row">
                <div class="col-md-3 col-sm-6">
                    <div class="card card-statistic-1">
                        <div class="card-icon bg-success">
                            <i class="fas fa-dollar-sign"></i>
                        </div>
                        <div class="card-wrap">
                            <div class="card-header">
                                <h4>Total Donations</h4>
                            </div>
                            <div class="card-body">
                                ${{ number_format($total_amount, 2) }}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="card card-statistic-1">
                        <div class="card-icon bg-primary">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="card-wrap">
                            <div class="card-header">
                                <h4>Total Donors</h4>
                            </div>
                            <div class="card-body">
                                {{ $total_donors }}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="card card-statistic-1">
                        <div class="card-icon bg-info">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <div class="card-wrap">
                            <div class="card-header">
                                <h4>Average Donation</h4>
                            </div>
                            <div class="card-body">
                                ${{ number_format($average_donation, 2) }}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="card card-statistic-1">
                        <div class="card-icon bg-warning">
                            <i class="fas fa-calendar-day"></i>
                        </div>
                        <div class="card-wrap">
                            <div class="card-header">
                                <h4>Today's Donations</h4>
                            </div>
                            <div class="card-body">
                                ${{ number_format($today_donations, 2) }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>Filter Donations</h4>
                        </div>
                        <div class="card-body">
                            <form method="GET">
                                <div class="row">
                                    <div class="col-md-3">
                                        <select name="fundraiser_id" class="form-control">
                                            <option value="">All Fundraisers</option>
                                            @foreach($fundraisers as $fundraiser)
                                            <option value="{{ $fundraiser->id }}" {{ request('fundraiser_id') == $fundraiser->id ? 'selected' : '' }}>
                                                {{ Str::limit($fundraiser->title, 40) }}
                                            </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <select name="payment_method" class="form-control">
                                            <option value="">All Payment Methods</option>
                                            <option value="stripe" {{ request('payment_method') == 'stripe' ? 'selected' : '' }}>Stripe</option>
                                            <option value="paypal" {{ request('payment_method') == 'paypal' ? 'selected' : '' }}>PayPal</option>
                                            <option value="razorpay" {{ request('payment_method') == 'razorpay' ? 'selected' : '' }}>Razorpay</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <input type="text" name="search" class="form-control" placeholder="Search by donor name or email..." value="{{ request('search') }}">
                                    </div>
                                    <div class="col-md-2">
                                        <button type="submit" class="btn btn-primary btn-block">
                                            <i class="fas fa-search"></i> Filter
                                        </button>
                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-3">
                                        <input type="date" name="date_from" class="form-control" placeholder="From Date" value="{{ request('date_from') }}">
                                    </div>
                                    <div class="col-md-3">
                                        <input type="date" name="date_to" class="form-control" placeholder="To Date" value="{{ request('date_to') }}">
                                    </div>
                                    <div class="col-md-3">
                                        <a href="{{ route('admin.fundraiser.donations') }}" class="btn btn-secondary">
                                            <i class="fas fa-redo"></i> Reset
                                        </a>
                                        <button type="submit" name="export" value="csv" class="btn btn-success">
                                            <i class="fas fa-download"></i> Export CSV
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Date</th>
                                            <th>Fundraiser</th>
                                            <th>Donor</th>
                                            <th>Amount</th>
                                            <th>Payment Method</th>
                                            <th>Transaction ID</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($donations as $donation)
                                        <tr>
                                            <td>{{ $donation->id }}</td>
                                            <td>{{ $donation->created_at->format('M d, Y h:i A') }}</td>
                                            <td>
                                                <a href="{{ route('admin.fundraiser.show', $donation->fundraiser_id) }}" target="_blank">
                                                    {{ Str::limit($donation->fundraiser->title, 30) }}
                                                </a>
                                            </td>
                                            <td>
                                                @if($donation->is_anonymous)
                                                <span class="text-muted">Anonymous</span>
                                                @else
                                                <strong>{{ $donation->donor_name }}</strong><br>
                                                <small class="text-muted">{{ $donation->donor_email }}</small>
                                                @endif
                                            </td>
                                            <td>
                                                <strong class="text-success">${{ number_format($donation->amount, 2) }}</strong>
                                                @if($donation->platform_fee > 0)
                                                <br><small class="text-muted">Fee: ${{ number_format($donation->platform_fee, 2) }}</small>
                                                @endif
                                            </td>
                                            <td>
                                                @if($donation->payment_method == 'stripe')
                                                <span class="badge badge-primary"><i class="fab fa-cc-stripe"></i> Stripe</span>
                                                @elseif($donation->payment_method == 'paypal')
                                                <span class="badge badge-info"><i class="fab fa-paypal"></i> PayPal</span>
                                                @elseif($donation->payment_method == 'razorpay')
                                                <span class="badge badge-success"><i class="fas fa-rupee-sign"></i> Razorpay</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($donation->transaction_id)
                                                <code style="font-size: 11px;">{{ Str::limit($donation->transaction_id, 20) }}</code>
                                                @else
                                                <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td>
                                                <button type="button" class="btn btn-info btn-sm" data-toggle="modal" data-target="#viewModal{{ $donation->id }}">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            </td>
                                        </tr>

                                        <!-- View Modal -->
                                        <div class="modal fade" id="viewModal{{ $donation->id }}" tabindex="-1">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5>Donation Details</h5>
                                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <table class="table table-bordered">
                                                            <tr>
                                                                <th width="150">Donation ID</th>
                                                                <td>{{ $donation->id }}</td>
                                                            </tr>
                                                            <tr>
                                                                <th>Fundraiser</th>
                                                                <td>{{ $donation->fundraiser->title }}</td>
                                                            </tr>
                                                            <tr>
                                                                <th>Donor Name</th>
                                                                <td>{{ $donation->is_anonymous ? 'Anonymous' : $donation->donor_name }}</td>
                                                            </tr>
                                                            @if(!$donation->is_anonymous)
                                                            <tr>
                                                                <th>Email</th>
                                                                <td>{{ $donation->donor_email }}</td>
                                                            </tr>
                                                            <tr>
                                                                <th>Phone</th>
                                                                <td>{{ $donation->donor_phone ?? 'N/A' }}</td>
                                                            </tr>
                                                            @endif
                                                            <tr>
                                                                <th>Amount</th>
                                                                <td><strong class="text-success">${{ number_format($donation->amount, 2) }}</strong></td>
                                                            </tr>
                                                            <tr>
                                                                <th>Platform Fee</th>
                                                                <td>${{ number_format($donation->platform_fee, 2) }}</td>
                                                            </tr>
                                                            <tr>
                                                                <th>Gateway Fee</th>
                                                                <td>${{ number_format($donation->payment_gateway_fee, 2) }}</td>
                                                            </tr>
                                                            <tr>
                                                                <th>Net to Campaign</th>
                                                                <td><strong>${{ number_format($donation->amount - $donation->platform_fee - $donation->payment_gateway_fee, 2) }}</strong></td>
                                                            </tr>
                                                            <tr>
                                                                <th>Payment Method</th>
                                                                <td>{{ ucfirst($donation->payment_method) }}</td>
                                                            </tr>
                                                            <tr>
                                                                <th>Transaction ID</th>
                                                                <td><code>{{ $donation->transaction_id ?? 'N/A' }}</code></td>
                                                            </tr>
                                                            <tr>
                                                                <th>Payment Status</th>
                                                                <td><span class="badge badge-success">Success</span></td>
                                                            </tr>
                                                            @if($donation->message)
                                                            <tr>
                                                                <th>Message</th>
                                                                <td>{{ $donation->message }}</td>
                                                            </tr>
                                                            @endif
                                                            <tr>
                                                                <th>Date & Time</th>
                                                                <td>{{ $donation->created_at->format('F d, Y h:i A') }}</td>
                                                            </tr>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        @empty
                                        <tr>
                                            <td colspan="8" class="text-center">No donations found</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            <div class="mt-3">
                                {{ $donations->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
