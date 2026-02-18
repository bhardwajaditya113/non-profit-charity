@extends('admin.layouts.app')

@section('main_content')
<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Withdrawal Requests</h1>
        </div>
        <div class="section-body">
            <div class="row">
                <div class="col-md-3 col-sm-6">
                    <div class="card card-statistic-1">
                        <div class="card-icon bg-warning">
                            <i class="far fa-clock"></i>
                        </div>
                        <div class="card-wrap">
                            <div class="card-header">
                                <h4>Pending</h4>
                            </div>
                            <div class="card-body">
                                {{ $pending_count }}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="card card-statistic-1">
                        <div class="card-icon bg-primary">
                            <i class="fas fa-spinner"></i>
                        </div>
                        <div class="card-wrap">
                            <div class="card-header">
                                <h4>Processing</h4>
                            </div>
                            <div class="card-body">
                                {{ $processing_count }}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="card card-statistic-1">
                        <div class="card-icon bg-success">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="card-wrap">
                            <div class="card-header">
                                <h4>Completed</h4>
                            </div>
                            <div class="card-body">
                                {{ $completed_count }}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="card card-statistic-1">
                        <div class="card-icon bg-info">
                            <i class="fas fa-dollar-sign"></i>
                        </div>
                        <div class="card-wrap">
                            <div class="card-header">
                                <h4>Total Amount</h4>
                            </div>
                            <div class="card-body">
                                ${{ number_format($total_amount, 2) }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>Filter Withdrawals</h4>
                        </div>
                        <div class="card-body">
                            <form method="GET">
                                <div class="row">
                                    <div class="col-md-4">
                                        <select name="status" class="form-control">
                                            <option value="">All Status</option>
                                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                            <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>Processing</option>
                                            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                                            <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <input type="text" name="search" class="form-control" placeholder="Search by fundraiser or user..." value="{{ request('search') }}">
                                    </div>
                                    <div class="col-md-2">
                                        <button type="submit" class="btn btn-primary btn-block">
                                            <i class="fas fa-search"></i> Filter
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
                                            <th>Fundraiser</th>
                                            <th>User</th>
                                            <th>Amount</th>
                                            <th>Bank Details</th>
                                            <th>Status</th>
                                            <th>Requested</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($withdrawals as $withdrawal)
                                        <tr>
                                            <td>{{ $withdrawal->id }}</td>
                                            <td>
                                                <strong>{{ Str::limit($withdrawal->fundraiser->title, 30) }}</strong><br>
                                                <small class="text-muted">Raised: ${{ number_format($withdrawal->fundraiser->raised_amount) }}</small>
                                            </td>
                                            <td>
                                                {{ $withdrawal->fundraiser->user->name }}<br>
                                                <small class="text-muted">{{ $withdrawal->fundraiser->user->email }}</small>
                                            </td>
                                            <td>
                                                <strong class="text-success">${{ number_format($withdrawal->amount, 2) }}</strong><br>
                                                <small class="text-muted">
                                                    Fee: ${{ number_format($withdrawal->platform_fee, 2) }}<br>
                                                    Net: ${{ number_format($withdrawal->net_amount, 2) }}
                                                </small>
                                            </td>
                                            <td>
                                                <small>
                                                    <strong>{{ $withdrawal->bank_name }}</strong><br>
                                                    Acc: {{ $withdrawal->bank_account_number }}<br>
                                                    Routing: {{ $withdrawal->bank_routing_number }}<br>
                                                    Name: {{ $withdrawal->bank_account_name }}
                                                </small>
                                            </td>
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
                                            <td>{{ $withdrawal->created_at->format('M d, Y') }}</td>
                                            <td class="text-nowrap">
                                                <button type="button" class="btn btn-info btn-sm" 
                                                        data-toggle="modal" 
                                                        data-target="#viewModal{{ $withdrawal->id }}">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                
                                                @if($withdrawal->status == 'pending')
                                                <button type="button" class="btn btn-success btn-sm" 
                                                        data-toggle="modal" 
                                                        data-target="#approveModal{{ $withdrawal->id }}">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                                <button type="button" class="btn btn-danger btn-sm" 
                                                        data-toggle="modal" 
                                                        data-target="#rejectModal{{ $withdrawal->id }}">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                                @endif
                                                
                                                @if($withdrawal->status == 'processing')
                                                <button type="button" class="btn btn-primary btn-sm" 
                                                        data-toggle="modal" 
                                                        data-target="#completeModal{{ $withdrawal->id }}">
                                                    <i class="fas fa-check-circle"></i> Complete
                                                </button>
                                                @endif
                                            </td>
                                        </tr>

                                        <!-- View Modal -->
                                        <div class="modal fade" id="viewModal{{ $withdrawal->id }}" tabindex="-1">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5>Withdrawal Details</h5>
                                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <table class="table table-bordered">
                                                            <tr>
                                                                <th>Fundraiser</th>
                                                                <td>{{ $withdrawal->fundraiser->title }}</td>
                                                            </tr>
                                                            <tr>
                                                                <th>Amount</th>
                                                                <td>${{ number_format($withdrawal->amount, 2) }}</td>
                                                            </tr>
                                                            <tr>
                                                                <th>Platform Fee</th>
                                                                <td>${{ number_format($withdrawal->platform_fee, 2) }}</td>
                                                            </tr>
                                                            <tr>
                                                                <th>Net Amount</th>
                                                                <td><strong>${{ number_format($withdrawal->net_amount, 2) }}</strong></td>
                                                            </tr>
                                                            <tr>
                                                                <th>Bank Name</th>
                                                                <td>{{ $withdrawal->bank_name }}</td>
                                                            </tr>
                                                            <tr>
                                                                <th>Account Name</th>
                                                                <td>{{ $withdrawal->bank_account_name }}</td>
                                                            </tr>
                                                            <tr>
                                                                <th>Account Number</th>
                                                                <td>{{ $withdrawal->bank_account_number }}</td>
                                                            </tr>
                                                            <tr>
                                                                <th>Routing Number</th>
                                                                <td>{{ $withdrawal->bank_routing_number }}</td>
                                                            </tr>
                                                            @if($withdrawal->notes)
                                                            <tr>
                                                                <th>Notes</th>
                                                                <td>{{ $withdrawal->notes }}</td>
                                                            </tr>
                                                            @endif
                                                            @if($withdrawal->transaction_id)
                                                            <tr>
                                                                <th>Transaction ID</th>
                                                                <td><code>{{ $withdrawal->transaction_id }}</code></td>
                                                            </tr>
                                                            @endif
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Approve Modal -->
                                        <div class="modal fade" id="approveModal{{ $withdrawal->id }}" tabindex="-1">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <form method="POST" action="{{ route('admin.withdrawal.approve', $withdrawal->id) }}">
                                                        @csrf
                                                        <div class="modal-header bg-success text-white">
                                                            <h5>Approve Withdrawal</h5>
                                                            <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <p>Approve withdrawal of <strong>${{ number_format($withdrawal->net_amount, 2) }}</strong> to {{ $withdrawal->bank_account_name }}?</p>
                                                            <div class="form-group">
                                                                <label>Admin Notes (Optional)</label>
                                                                <textarea name="admin_notes" class="form-control" rows="3"></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                                            <button type="submit" class="btn btn-success">Approve & Process</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Reject Modal -->
                                        <div class="modal fade" id="rejectModal{{ $withdrawal->id }}" tabindex="-1">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <form method="POST" action="{{ route('admin.withdrawal.reject', $withdrawal->id) }}">
                                                        @csrf
                                                        <div class="modal-header bg-danger text-white">
                                                            <h5>Reject Withdrawal</h5>
                                                            <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <p>Reject withdrawal request of <strong>${{ number_format($withdrawal->amount, 2) }}</strong>?</p>
                                                            <div class="form-group">
                                                                <label>Reason for Rejection *</label>
                                                                <textarea name="rejection_reason" class="form-control" rows="3" required></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                                            <button type="submit" class="btn btn-danger">Reject Request</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Complete Modal -->
                                        <div class="modal fade" id="completeModal{{ $withdrawal->id }}" tabindex="-1">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <form method="POST" action="{{ route('admin.withdrawal.complete', $withdrawal->id) }}">
                                                        @csrf
                                                        <div class="modal-header bg-primary text-white">
                                                            <h5>Complete Withdrawal</h5>
                                                            <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <p>Mark this withdrawal as completed?</p>
                                                            <div class="form-group">
                                                                <label>Transaction ID *</label>
                                                                <input type="text" name="transaction_id" class="form-control" required>
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Completion Notes (Optional)</label>
                                                                <textarea name="completion_notes" class="form-control" rows="2"></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                                            <button type="submit" class="btn btn-primary">Mark as Completed</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                        @empty
                                        <tr>
                                            <td colspan="8" class="text-center">No withdrawal requests found</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            <div class="mt-3">
                                {{ $withdrawals->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
