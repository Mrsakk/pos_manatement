@extends('layouts.main')

@section('title', 'Edit Customer')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Edit Customer 👤</h1>
        <p class="page-subtitle">Update customer information</p>
    </div>
    <a href="{{ route('customers.index') }}" class="btn btn-outline-secondary" style="border-radius: 14px; padding: 14px 24px;">
        <i class="fas fa-arrow-left me-2"></i> Back
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card animate-fade-in" style="border-radius: 24px; overflow: hidden;">
            <div class="card-header" style="background: linear-gradient(135deg, #f8fafc, #e2e8f0); padding: 24px;">
                <span><i class="fas fa-user-edit" style="color: var(--warning);"></i> Update Customer Information</span>
            </div>
            <div class="card-body" style="padding: 32px;">
                <form action="{{ route('customers.update', $customer->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf @method('PUT')
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-hashtag me-2" style="color: var(--primary);"></i>Customer Code
                                </label>
                                <input type="text" name="customer_code" class="form-control" value="{{ $customer->customer_code }}" required style="border-radius: 14px; padding: 16px;">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-user me-2" style="color: var(--primary);"></i>Full Name
                                </label>
                                <input type="text" name="name" class="form-control" value="{{ $customer->name }}" required style="border-radius: 14px; padding: 16px;">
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
                                        @if($customer->image)
                                            <img id="preview" src="{{ Storage::url($customer->image) }}" alt="Customer Photo" style="max-width: 100%; max-height: 200px; border-radius: 12px; margin-bottom: 12px; display: block;">
                                        @else
                                            <i class="fas fa-cloud-upload-alt" style="font-size: 48px; color: var(--gray-400); margin-bottom: 12px;"></i>
                                            <p class="mb-1" style="color: var(--text-secondary);">Click to upload photo</p>
                                            <small class="text-muted">PNG, JPG, GIF, WEBP (Max 2MB)</small>
                                        @endif
                                    </div>
                                    <img id="previewNew" src="" alt="Preview" style="display: none; max-width: 100%; max-height: 200px; border-radius: 12px; margin-bottom: 12px;">
                                </div>
                                <input type="file" name="image" id="customer_image" class="d-none" accept="image/*" onchange="previewImage(this)">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-venus-mars me-2" style="color: var(--purple);"></i>Gender
                                </label>
                                <select name="gender" class="form-select" style="border-radius: 14px; padding: 16px;">
                                    <option value="">Select Gender</option>
                                    <option value="Male" {{ $customer->gender == 'Male' ? 'selected' : '' }}>Male</option>
                                    <option value="Female" {{ $customer->gender == 'Female' ? 'selected' : '' }}>Female</option>
                                    <option value="Other" {{ $customer->gender == 'Other' ? 'selected' : '' }}>Other</option>
                                </select>
                            </div>
                        </div>
                    </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-phone me-2" style="color: var(--success);"></i>Phone Number
                                </label>
                                <input type="text" name="phone" class="form-control" value="{{ $customer->phone }}" style="border-radius: 14px; padding: 16px;">
                            </div>
                        </div>
                    </div>
                    <div class="row g-4 mt-2">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-envelope me-2" style="color: var(--info);"></i>Email (Optional)
                                </label>
                                <input type="email" name="email" class="form-control" value="{{ $customer->email }}" style="border-radius: 14px; padding: 16px;">
                            </div>
                        </div>
                    </div>
                    <div class="form-group mt-4">
                        <label class="form-label">
                            <i class="fas fa-map-marker-alt me-2" style="color: var(--warning);"></i>Address
                        </label>
                        <textarea name="address" class="form-control" rows="3" style="border-radius: 14px; padding: 16px;">{{ $customer->address }}</textarea>
                    </div>
                    <hr class="my-5" style="border-top: 2px dashed var(--border-color);">
                    <div class="d-flex gap-3">
                        <button type="submit" class="btn btn-success btn-lg" style="border-radius: 14px; padding: 16px 32px;">
                            <i class="fas fa-save me-2"></i>Update Customer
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
            document.getElementById('previewNew').src = e.target.result;
            document.getElementById('previewNew').style.display = 'block';
            document.getElementById('previewContainer').style.display = 'none';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection
