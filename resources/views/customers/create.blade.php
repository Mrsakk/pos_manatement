@extends('layouts.main')

@section('title', 'Add Customer')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Add Customer 👤</h1>
        <p class="page-subtitle">Register a new customer</p>
    </div>
    <a href="{{ route('customers.index') }}" class="btn btn-outline-secondary" style="border-radius: 14px; padding: 14px 24px;">
        <i class="fas fa-arrow-left me-2"></i> Back
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card animate-fade-in" style="border-radius: 24px; overflow: hidden;">
            <div class="card-header" style="background: linear-gradient(135deg, #f8fafc, #e2e8f0); padding: 24px;">
                <span><i class="fas fa-user-plus" style="color: var(--success);"></i> New Customer Information</span>
            </div>
            <div class="card-body" style="padding: 32px;">
                <form action="{{ route('customers.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-hashtag me-2" style="color: var(--primary);"></i>Customer Code
                                </label>
                                <input type="text" name="customer_code" class="form-control" required placeholder="e.g., CST-001" style="border-radius: 14px; padding: 16px;">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-user me-2" style="color: var(--primary);"></i>Full Name
                                </label>
                                <input type="text" name="name" class="form-control" required placeholder="Enter customer name" style="border-radius: 14px; padding: 16px;">
                            </div>
                        </div>
                    </div>
                    <div class="row g-4 mt-2">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-image me-2" style="color: var(--warning);"></i>Customer Photo
                                </label>
                                <div class="image-upload-wrapper" style="border: 2px dashed var(--border-color); border-radius: 16px; padding: 24px; text-align: center; cursor: pointer; transition: all 0.3s ease;" onclick="document.getElementById('customer_image').click()">
                                    <div id="previewContainer">
                                        <i class="fas fa-cloud-upload-alt" style="font-size: 48px; color: var(--gray-400); margin-bottom: 12px;"></i>
                                        <p class="mb-1" style="color: var(--text-secondary);">Click to upload photo</p>
                                        <small class="text-muted">PNG, JPG, GIF, WEBP (Max 2MB)</small>
                                    </div>
                                    <img id="preview" src="" alt="Preview" style="display: none; max-width: 100%; max-height: 200px; border-radius: 12px; margin-bottom: 12px;">
                                </div>
                                <input type="file" name="image" id="customer_image" class="d-none" accept="image/*" onchange="previewImage(this)">
                            </div>
                        </div>
                        <div class="col-md-6">
                    <div class="row g-4 mt-2">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-venus-mars me-2" style="color: var(--purple);"></i>Gender
                                </label>
                                <select name="gender" class="form-select" style="border-radius: 14px; padding: 16px;">
                                    <option value="">Select Gender</option>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-phone me-2" style="color: var(--success);"></i>Phone Number
                                </label>
                                <input type="text" name="phone" class="form-control" placeholder="Enter phone number" style="border-radius: 14px; padding: 16px;">
                            </div>
                        </div>
                    </div>
                    <div class="row g-4 mt-2">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-envelope me-2" style="color: var(--info);"></i>Email (Optional)
                                </label>
                                <input type="email" name="email" class="form-control" placeholder="Enter email address" style="border-radius: 14px; padding: 16px;">
                            </div>
                        </div>
                    </div>
                    <div class="form-group mt-4">
                        <label class="form-label">
                            <i class="fas fa-map-marker-alt me-2" style="color: var(--warning);"></i>Address
                        </label>
                        <textarea name="address" class="form-control" rows="3" placeholder="Enter customer address (optional)" style="border-radius: 14px; padding: 16px;"></textarea>
                    </div>
                    <hr class="my-5" style="border-top: 2px dashed var(--border-color);">
                    <div class="d-flex gap-3">
                        <button type="submit" class="btn btn-success btn-lg" style="border-radius: 14px; padding: 16px 32px;">
                            <i class="fas fa-save me-2"></i>Create Customer
                        </button>
                        <a href="{{ route('customers.index') }}" class="btn btn-outline-secondary btn-lg" style="border-radius: 14px; padding: 16px 32px;">
                            <i class="fas fa-times me-2"></i>Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('preview').src = e.target.result;
            document.getElementById('preview').style.display = 'block';
            document.getElementById('previewContainer').style.display = 'none';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection
