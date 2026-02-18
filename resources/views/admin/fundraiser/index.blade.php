@extends('admin.layouts.app')

@section('main_content')
<div class="main-content">
    <section class="section">
        <div class="section-header justify-content-between">
            <h1>Manage Fundraisers</h1>
            <div class="ml-auto">
                <a href="{{ route('admin.fundraiser.categories') }}" class="btn btn-primary">
                    <i class="fas fa-list"></i> Manage Categories
                </a>
            </div>
        </div>
        <div class="section-body">
            <div class="row">
                <div class="col-md-3 col-sm-6 col-12">
                    <div class="card card-statistic-1">
                        <div class="card-icon bg-primary">
                            <i class="far fa-flag"></i>
                        </div>
                        <div class="card-wrap">
                            <div class="card-header">
                                <h4>Total Fundraisers</h4>
                            </div>
                            <div class="card-body">
                                {{ $total_fundraisers }}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 col-12">
                    <div class="card card-statistic-1">
                        <div class="card-icon bg-warning">
                            <i class="far fa-clock"></i>
                        </div>
                        <div class="card-wrap">
                            <div class="card-header">
                                <h4>Pending Review</h4>
                            </div>
                            <div class="card-body">
                                {{ $pending_fundraisers }}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 col-12">
                    <div class="card card-statistic-1">
                        <div class="card-icon bg-success">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="card-wrap">
                            <div class="card-header">
                                <h4>Active Campaigns</h4>
                            </div>
                            <div class="card-body">
                                {{ $active_fundraisers }}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 col-12">
                    <div class="card card-statistic-1">
                        <div class="card-icon bg-info">
                            <i class="fas fa-dollar-sign"></i>
                        </div>
                        <div class="card-wrap">
                            <div class="card-header">
                                <h4>Total Raised</h4>
                            </div>
                            <div class="card-body">
                                ${{ number_format($total_raised, 2) }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>Filter Fundraisers</h4>
                        </div>
                        <div class="card-body">
                            <form method="GET" action="{{ route('admin.fundraiser.index') }}">
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <select name="status" class="form-control">
                                                <option value="">All Status</option>
                                                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                                                <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                                                <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <select name="category" class="form-control">
                                                <option value="">All Categories</option>
                                                @foreach($categories as $category)
                                                <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                                    {{ $category->name }}
                                                </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <input type="text" name="search" class="form-control" placeholder="Search by title or creator..." value="{{ request('search') }}">
                                        </div>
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
                                <table class="table table-bordered table-hover" id="example1">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Title</th>
                                            <th>Creator</th>
                                            <th>Category</th>
                                            <th>Goal</th>
                                            <th>Raised</th>
                                            <th>Progress</th>
                                            <th>Status</th>
                                            <th>Created</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($fundraisers as $fundraiser)
                                        <tr>
                                            <td>{{ $fundraiser->id }}</td>
                                            <td>
                                                <strong>{{ Str::limit($fundraiser->title, 40) }}</strong>
                                                @if($fundraiser->is_featured)
                                                <span class="badge badge-warning">Featured</span>
                                                @endif
                                                @if($fundraiser->is_verified)
                                                <span class="badge badge-info">Verified</span>
                                                @endif
                                                @if($fundraiser->is_urgent)
                                                <span class="badge badge-danger">Urgent</span>
                                                @endif
                                            </td>
                                            <td>
                                                {{ $fundraiser->user->name }}<br>
                                                <small class="text-muted">{{ $fundraiser->user->email }}</small>
                                            </td>
                                            <td>{{ $fundraiser->category->name ?? 'N/A' }}</td>
                                            <td>${{ number_format($fundraiser->goal_amount) }}</td>
                                            <td>${{ number_format($fundraiser->raised_amount) }}</td>
                                            <td>
                                                <div class="progress" style="height: 20px;">
                                                    <div class="progress-bar bg-success" role="progressbar" 
                                                         style="width: {{ $fundraiser->progress_percentage }}%"
                                                         aria-valuenow="{{ $fundraiser->progress_percentage }}" 
                                                         aria-valuemin="0" aria-valuemax="100">
                                                        {{ number_format($fundraiser->progress_percentage, 1) }}%
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                @if($fundraiser->status == 'pending')
                                                <span class="badge badge-warning">Pending</span>
                                                @elseif($fundraiser->status == 'active')
                                                <span class="badge badge-success">Active</span>
                                                @elseif($fundraiser->status == 'completed')
                                                <span class="badge badge-info">Completed</span>
                                                @elseif($fundraiser->status == 'rejected')
                                                <span class="badge badge-danger">Rejected</span>
                                                @endif
                                            </td>
                                            <td>{{ $fundraiser->created_at->format('M d, Y') }}</td>
                                            <td class="text-nowrap">
                                                <a href="{{ route('admin.fundraiser.show', $fundraiser->id) }}" 
                                                   class="btn btn-primary btn-sm" title="View Details">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                
                                                @if($fundraiser->status == 'pending')
                                                <a href="{{ route('admin.fundraiser.approve', $fundraiser->id) }}" 
                                                   class="btn btn-success btn-sm" 
                                                   onclick="return confirm('Approve this fundraiser?');" title="Approve">
                                                    <i class="fas fa-check"></i>
                                                </a>
                                                <a href="{{ route('admin.fundraiser.reject', $fundraiser->id) }}" 
                                                   class="btn btn-danger btn-sm" 
                                                   onclick="return confirm('Reject this fundraiser?');" title="Reject">
                                                    <i class="fas fa-times"></i>
                                                </a>
                                                @endif
                                                
                                                @if($fundraiser->status == 'active')
                                                <a href="{{ route('admin.fundraiser.toggleFeature', $fundraiser->id) }}" 
                                                   class="btn btn-warning btn-sm" title="Toggle Featured">
                                                    <i class="fas fa-star"></i>
                                                </a>
                                                <a href="{{ route('admin.fundraiser.verify', $fundraiser->id) }}" 
                                                   class="btn btn-info btn-sm" title="Verify">
                                                    <i class="fas fa-shield-alt"></i>
                                                </a>
                                                @endif
                                                
                                                <a href="{{ route('admin.fundraiser.delete', $fundraiser->id) }}" 
                                                   class="btn btn-danger btn-sm" 
                                                   onclick="return confirm('Delete this fundraiser? This cannot be undone.');">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="10" class="text-center">No fundraisers found</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            <div class="mt-3">
                                {{ $fundraisers->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
