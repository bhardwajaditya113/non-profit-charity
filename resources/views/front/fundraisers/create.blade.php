@extends('front.layouts.app')

@section('main_content')
<div class="page-top" style="background-image: url({{ asset('uploads/'.$global_setting_data->banner) }})">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h2>Start a Fundraiser</h2>
                <div class="breadcrumb-container">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('fundraisers') }}">Fundraisers</a></li>
                        <li class="breadcrumb-item active">Start Fundraiser</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="create-fundraiser pt_50 pb_70">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <!-- Steps Indicator -->
                <div class="steps-indicator mb-5">
                    <div class="row text-center">
                        <div class="col-md-4 mb-3">
                            <div class="step active">
                                <div class="step-icon mb-2">
                                    <i class="fas fa-info-circle fa-3x text-primary"></i>
                                </div>
                                <h6>Step 1</h6>
                                <p class="text-muted small">Basic Information</p>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="step">
                                <div class="step-icon mb-2">
                                    <i class="fas fa-upload fa-3x text-secondary"></i>
                                </div>
                                <h6>Step 2</h6>
                                <p class="text-muted small">Photos & Documents</p>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="step">
                                <div class="step-icon mb-2">
                                    <i class="fas fa-check fa-3x text-secondary"></i>
                                </div>
                                <h6>Step 3</h6>
                                <p class="text-muted small">Review & Submit</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body p-4">
                        <form action="{{ route('user.fundraiser.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <!-- Basic Information -->
                            <h4 class="mb-4"><i class="fas fa-info-circle text-primary"></i> Basic Information</h4>
                            
                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <label class="form-label">Fundraiser Title *</label>
                                    <input type="text" name="title" class="form-control" placeholder="Help [Name] Fight Cancer" required maxlength="255">
                                    <small class="text-muted">Choose a clear, descriptive title that tells people what you need help with</small>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Category *</label>
                                    <select name="category_id" class="form-select" required>
                                        <option value="">Select Category</option>
                                        @foreach($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Goal Amount (₹) *</label>
                                    <input type="number" name="goal_amount" class="form-control" placeholder="100000" min="1000" required>
                                    <small class="text-muted">Minimum: ₹1,000</small>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Short Description *</label>
                                <textarea name="short_description" class="form-control" rows="2" placeholder="Brief summary (max 500 characters)" required maxlength="500"></textarea>
                                <small class="text-muted">This will appear in search results and previews</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Full Story *</label>
                                <textarea name="description" class="form-control" rows="8" placeholder="Tell your complete story... Why do you need help? What will the funds be used for?" required minlength="100"></textarea>
                                <small class="text-muted">Minimum 100 characters. Be detailed and honest.</small>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">End Date (Optional)</label>
                                    <input type="date" name="end_date" class="form-control" min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                                    <small class="text-muted">Leave blank for no deadline</small>
                                </div>
                            </div>

                            <hr class="my-4">

                            <!-- Beneficiary Information -->
                            <h4 class="mb-4"><i class="fas fa-user text-primary"></i> Beneficiary Information</h4>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Beneficiary Name *</label>
                                    <input type="text" name="beneficiary_name" class="form-control" placeholder="Full name of person who will receive help" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Your Relationship *</label>
                                    <input type="text" name="beneficiary_relation" class="form-control" placeholder="Self / Mother / Friend / etc." required>
                                </div>
                            </div>

                            <hr class="my-4">

                            <!-- Location -->
                            <h4 class="mb-4"><i class="fas fa-map-marker-alt text-primary"></i> Location</h4>

                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <label class="form-label">Full Address/Location *</label>
                                    <input type="text" name="location" class="form-control" placeholder="Street address or locality" required>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label class="form-label">City *</label>
                                    <input type="text" name="city" class="form-control" placeholder="City" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">State *</label>
                                    <input type="text" name="state" class="form-control" placeholder="State" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Country</label>
                                    <input type="text" name="country" class="form-control" value="India" readonly>
                                </div>
                            </div>

                            <hr class="my-4">

                            <!-- Photos & Documents -->
                            <h4 class="mb-4"><i class="fas fa-image text-primary"></i> Photos & Documents</h4>

                            <div class="mb-3">
                                <label class="form-label">Featured Photo *</label>
                                <input type="file" name="featured_photo" class="form-control" accept="image/*" required>
                                <small class="text-muted">Main image for your fundraiser (JPG, PNG, max 5MB)</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Beneficiary Photo (Optional)</label>
                                <input type="file" name="beneficiary_photo" class="form-control" accept="image/*">
                                <small class="text-muted">Photo of the person who needs help</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Additional Photos (Optional)</label>
                                <input type="file" name="gallery_photos[]" class="form-control" accept="image/*" multiple>
                                <small class="text-muted">You can upload multiple photos</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Supporting Documents (Optional)</label>
                                <input type="file" name="documents[]" class="form-control" accept=".pdf,.jpg,.jpeg,.png" multiple>
                                <small class="text-muted">Medical reports, bills, certificates, etc. (PDF, JPG, PNG, max 5MB each)</small>
                            </div>

                            <hr class="my-4">

                            <!-- Terms & Conditions -->
                            <div class="mb-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="terms" required>
                                    <label class="form-check-label" for="terms">
                                        I agree to the <a href="{{ route('terms') }}" target="_blank">Terms & Conditions</a> and confirm that all information provided is accurate and truthful. I understand that providing false information may result in campaign suspension.
                                    </label>
                                </div>
                            </div>

                            <!-- Important Notes -->
                            <div class="alert alert-info mb-4">
                                <h6><i class="fas fa-info-circle"></i> Important Information</h6>
                                <ul class="mb-0 small">
                                    <li>Your fundraiser will be reviewed within 24-48 hours</li>
                                    <li>A 5% platform fee will be deducted from donations</li>
                                    <li>You can withdraw funds anytime after approval</li>
                                    <li>You'll receive email notifications for all donations</li>
                                    <li>Keep your beneficiaries updated with progress posts</li>
                                </ul>
                            </div>

                            <!-- Submit Button -->
                            <div class="d-grid">
                                <button type="submit" class="btn btn-success btn-lg">
                                    <i class="fas fa-check-circle"></i> Submit for Review
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Help Section -->
                <div class="card mt-4">
                    <div class="card-body">
                        <h5><i class="fas fa-question-circle text-warning"></i> Need Help?</h5>
                        <p class="mb-2">Creating a successful fundraiser:</p>
                        <ul class="small">
                            <li>Be honest and transparent about your situation</li>
                            <li>Include clear photos and relevant documents</li>
                            <li>Set a realistic funding goal</li>
                            <li>Share regular updates with your donors</li>
                            <li>Share your fundraiser on social media</li>
                        </ul>
                        <a href="{{ route('contact') }}" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-envelope"></i> Contact Support
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
