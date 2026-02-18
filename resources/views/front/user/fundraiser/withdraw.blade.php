@extends('front.layouts.app')

@section('main_content')
<div class="page-top" style="background-image: url({{ asset('uploads/banner.jpg') }})">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h2>Withdraw Funds</h2>
                <div class="breadcrumb-container">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('user.fundraiser.index') }}">My Fundraisers</a></li>
                        <li class="breadcrumb-item active">Withdraw Funds</li>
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
                <div class="row">
                    <div class="col-md-4">
                        <div class="card text-center">
                            <div class="card-body">
                                <i class="fas fa-dollar-sign fa-3x text-success mb-3"></i>
                                <h5>Total Raised</h5>
                                <h3 class="text-success">${{ number_format($fundraiser->raised_amount, 2) }}</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card text-center">
                            <div class="card-body">
                                <i class="fas fa-hand-holding-usd fa-3x text-warning mb-3"></i>
                                <h5>Already Withdrawn</h5>
                                <h3 class="text-warning">${{ number_format($total_withdrawn, 2) }}</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card text-center">
                            <div class="card-body">
                                <i class="fas fa-wallet fa-3x text-primary mb-3"></i>
                                <h5>Available Balance</h5>
                                <h3 class="text-primary">${{ number_format($available_balance, 2) }}</h3>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h4>Fundraiser Details</h4>
                    </div>
                    <div class="card-body">
                        <h5>{{ $fundraiser->title }}</h5>
                        <p class="text-muted">{{ $fundraiser->category->name ?? 'N/A' }}</p>
                        <div class="progress mb-3" style="height: 25px;">
                            <div class="progress-bar bg-success" 
                                 style="width: {{ $fundraiser->progress_percentage }}%">
                                {{ number_format($fundraiser->progress_percentage, 1) }}% of ${{ number_format($fundraiser->goal_amount) }}
                            </div>
                        </div>
                        <p><strong>{{ $fundraiser->donors_count }}</strong> donations received</p>
                    </div>
                </div>

                @if($available_balance > 0)
                <div class="card mt-4">
                    <div class="card-header bg-success text-white">
                        <h4 class="mb-0">Request Withdrawal</h4>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('user.fundraiser.withdraw.submit', $fundraiser->id) }}">
                            @csrf
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle"></i> 
                                <strong>Note:</strong> A platform fee of 5% will be deducted from the withdrawal amount.
                                Payment processing fees may also apply.
                            </div>

                            <div class="form-group">
                                <label>Withdrawal Amount *</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">$</span>
                                    </div>
                                    <input type="number" 
                                           name="amount" 
                                           class="form-control" 
                                           step="0.01" 
                                           min="10" 
                                           max="{{ $available_balance }}" 
                                           value="{{ $available_balance }}"
                                           required>
                                </div>
                                <small class="form-text text-muted">
                                    Maximum available: ${{ number_format($available_balance, 2) }} 
                                    (Minimum withdrawal: $10.00)
                                </small>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Bank Name *</label>
                                        <input type="text" 
                                               name="bank_name" 
                                               class="form-control" 
                                               value="{{ $fundraiser->bank_name }}"
                                               required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Account Holder Name *</label>
                                        <input type="text" 
                                               name="bank_account_name" 
                                               class="form-control" 
                                               value="{{ $fundraiser->bank_account_name }}"
                                               required>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Account Number *</label>
                                        <input type="text" 
                                               name="bank_account_number" 
                                               class="form-control" 
                                               value="{{ $fundraiser->bank_account_number }}"
                                               required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Routing Number *</label>
                                        <input type="text" 
                                               name="bank_routing_number" 
                                               class="form-control" 
                                               value="{{ $fundraiser->bank_routing_number }}"
                                               required>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Additional Notes (Optional)</label>
                                <textarea name="notes" class="form-control" rows="3" placeholder="Any additional information..."></textarea>
                            </div>

                            <div class="form-group">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="agreeTerms" required>
                                    <label class="custom-control-label" for="agreeTerms">
                                        I confirm that the bank details provided are correct and I understand that 
                                        the withdrawal request will be processed within 3-5 business days.
                                    </label>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-success btn-lg btn-block">
                                <i class="fas fa-paper-plane"></i> Submit Withdrawal Request
                            </button>
                        </form>
                    </div>
                </div>
                @else
                <div class="card mt-4">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-exclamation-triangle fa-3x text-warning mb-3"></i>
                        <h4>No Funds Available</h4>
                        <p class="text-muted">
                            You don't have any available balance to withdraw at this time.
                            @if($pending_withdrawals > 0)
                            <br>You have <strong>{{ $pending_withdrawals }}</strong> pending withdrawal request(s).
                            @endif
                        </p>
                        <a href="{{ route('user.fundraiser.index') }}" class="btn btn-primary">
                            <i class="fas fa-arrow-left"></i> Back to My Fundraisers
                        </a>
                    </div>
                </div>
                @endif

                @if($withdrawal_history->count() > 0)
                <div class="card mt-4">
                    <div class="card-header">
                        <h4>Withdrawal History</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Amount</th>
                                        <th>Fee</th>
                                        <th>Net Amount</th>
                                        <th>Status</th>
                                        <th>Transaction ID</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($withdrawal_history as $withdrawal)
                                    <tr>
                                        <td>{{ $withdrawal->created_at->format('M d, Y') }}</td>
                                        <td>${{ number_format($withdrawal->amount, 2) }}</td>
                                        <td>${{ number_format($withdrawal->platform_fee, 2) }}</td>
                                        <td><strong>${{ number_format($withdrawal->net_amount, 2) }}</strong></td>
                                        <td>
                                            @if($withdrawal->status == 'pending')
                                            <span class="badge badge-warning">Pending</span>
                                            @elseif($withdrawal->status == 'processing')
                                            <span class="badge badge-primary">Processing</span>
                                            @elseif($withdrawal->status == 'completed')
                                            <span class="badge badge-success">Completed</span>
                                            @elseif($withdrawal->status == 'rejected')
                                            <span class="badge badge-danger">Rejected</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($withdrawal->transaction_id)
                                            <code>{{ $withdrawal->transaction_id }}</code>
                                            @else
                                            <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
