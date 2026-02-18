@extends('front.layouts.app')

@section('main_content')
<div class="page-top" style="background-image: url({{ asset('uploads/'.$global_setting_data->banner) }})">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h2>Financial Transparency</h2>
                <div class="breadcrumb-container">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('impact') }}">Impact</a></li>
                        <li class="breadcrumb-item active">Transparency</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="transparency-page pt_70 pb_70">
    <div class="container">
        <div class="text-center mb-5">
            <h2>Complete Financial Transparency</h2>
            <p class="lead text-muted">We believe in being completely transparent about how we use your donations</p>
        </div>

        <!-- Fund Utilization Chart -->
        <div class="row mb-5">
            <div class="col-lg-8 mx-auto">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0"><i class="fas fa-chart-pie"></i> Fund Utilization Breakdown</h4>
                    </div>
                    <div class="card-body p-4">
                        @foreach($fundUtilization as $item)
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-1">
                                <span><strong>{{ $item['label'] }}</strong></span>
                                <span><strong>{{ $item['percentage'] }}%</strong></span>
                            </div>
                            <div class="progress" style="height: 30px;">
                                <div class="progress-bar" 
                                     style="width: {{ $item['percentage'] }}%; background-color: {{ $item['color'] }}"
                                     role="progressbar">
                                    {{ $item['percentage'] }}%
                                </div>
                            </div>
                        </div>
                        @endforeach

                        <div class="alert alert-success mt-4">
                            <i class="fas fa-info-circle"></i> <strong>85%</strong> of every rupee donated goes directly to program expenses - that's above industry standards!
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Trust Badges -->
        @if($trustBadges->count() > 0)
        <div class="trust-section mb-5">
            <h3 class="text-center mb-4">Our Certifications & Recognition</h3>
            <div class="row justify-content-center">
                @foreach($trustBadges as $badge)
                <div class="col-lg-2 col-md-3 col-sm-4 col-6 mb-4">
                    <div class="trust-badge text-center p-3 border rounded h-100">
                        <img src="{{ $badge->image_url }}" alt="{{ $badge->name }}" class="img-fluid mb-2" style="max-height: 80px;">
                        <p class="small mb-0"><strong>{{ $badge->name }}</strong></p>
                        @if($badge->year)
                        <small class="text-muted">{{ $badge->year }}</small>
                        @endif
                        @if($badge->description)
                        <p class="small text-muted mt-2">{{ $badge->description }}</p>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Financial Reports by Year -->
        @if($financialReports->count() > 0)
        <div class="financial-reports">
            <h3 class="text-center mb-4">Download Our Reports</h3>
            
            <div class="row">
                @foreach($financialReports as $year => $reports)
                <div class="col-lg-6 mb-4">
                    <div class="card">
                        <div class="card-header bg-light">
                            <h5 class="mb-0">
                                <i class="fas fa-calendar-alt text-primary"></i> Fiscal Year {{ $year }}
                                <span class="badge bg-primary float-end">{{ $reports->count() }} Reports</span>
                            </h5>
                        </div>
                        <div class="list-group list-group-flush">
                            @foreach($reports as $report)
                            <a href="{{ route('report.download', $report->id) }}" class="list-group-item list-group-item-action">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h6 class="mb-1">{{ $report->title }}</h6>
                                        <small class="text-muted">
                                            <i class="fas fa-file-pdf text-danger"></i> {{ $report->type_label }}
                                        </small>
                                        <br>
                                        <small class="text-muted">
                                            <i class="fas fa-calendar"></i> {{ $report->report_date->format('F d, Y') }}
                                        </small>
                                        @if($report->summary)
                                        <p class="mt-2 mb-0 small">{{ Str::limit($report->summary, 150) }}</p>
                                        @endif
                                    </div>
                                    <div class="ms-3">
                                        <i class="fas fa-download text-primary fa-2x"></i>
                                    </div>
                                </div>
                            </a>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Transparency Commitments -->
        <div class="commitments mt-5">
            <div class="card bg-light">
                <div class="card-body p-5">
                    <h3 class="text-center mb-4">Our Transparency Commitments</h3>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="commitment-item d-flex">
                                <div class="icon me-3">
                                    <i class="fas fa-check-circle fa-2x text-success"></i>
                                </div>
                                <div>
                                    <h5>Regular Audits</h5>
                                    <p>Independent audits conducted annually by certified auditors</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="commitment-item d-flex">
                                <div class="icon me-3">
                                    <i class="fas fa-check-circle fa-2x text-success"></i>
                                </div>
                                <div>
                                    <h5>Public Reports</h5>
                                    <p>All financial reports made publicly available</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="commitment-item d-flex">
                                <div class="icon me-3">
                                    <i class="fas fa-check-circle fa-2x text-success"></i>
                                </div>
                                <div>
                                    <h5>Impact Tracking</h5>
                                    <p>Real-time updates on how donations are being used</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="commitment-item d-flex">
                                <div class="icon me-3">
                                    <i class="fas fa-check-circle fa-2x text-success"></i>
                                </div>
                                <div>
                                    <h5>Tax Compliance</h5>
                                    <p>Full compliance with 80G, 12A, and FCRA regulations</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="commitment-item d-flex">
                                <div class="icon me-3">
                                    <i class="fas fa-check-circle fa-2x text-success"></i>
                                </div>
                                <div>
                                    <h5>Donor Privacy</h5>
                                    <p>Your personal information is always protected</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="commitment-item d-flex">
                                <div class="icon me-3">
                                    <i class="fas fa-check-circle fa-2x text-success"></i>
                                </div>
                                <div>
                                    <h5>Open Communication</h5>
                                    <p>Questions? Reach out anytime for clarification</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contact for Questions -->
        <div class="text-center mt-5 p-5 bg-primary text-white rounded">
            <h3 class="mb-3">Have Questions About Our Finances?</h3>
            <p class="lead mb-4">We're here to answer any questions about how we use donations</p>
            <a href="{{ route('contact') }}" class="btn btn-light btn-lg">
                <i class="fas fa-envelope"></i> Contact Us
            </a>
        </div>
    </div>
</div>

@endsection
