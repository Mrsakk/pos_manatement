@extends('layouts.main')

@section('title', 'Add Category')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Add Category 🏷️</h1>
        <p class="page-subtitle">Create a new product category</p>
    </div>
    <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary" style="border-radius: 14px; padding: 14px 24px;">
        <i class="fas fa-arrow-left me-2"></i> Back
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card animate-fade-in" style="border-radius: 24px; overflow: hidden;">
            <div class="card-header" style="background: linear-gradient(135deg, #f8fafc, #e2e8f0); padding: 24px;">
                <span><i class="fas fa-plus-circle" style="color: var(--success);"></i> New Category</span>
            </div>
            <div class="card-body" style="padding: 32px;">
                <form action="{{ route('categories.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group mb-4">
                        <label class="form-label">
                            <i class="fas fa-tag me-2" style="color: var(--primary);"></i>Category Name
                        </label>
                        <input type="text" name="name" class="form-control" required placeholder="Enter category name" style="border-radius: 14px; padding: 16px;">
                    </div>
                    <div class="form-group mb-4">
                        <label class="form-label">
                            <i class="fas fa-image me-2" style="color: var(--warning);"></i>Category Image
                        </label>
                        <div class="image-upload-wrapper" style="border: 2px dashed var(--border-color); border-radius: 16px; padding: 24px; text-align: center; cursor: pointer; transition: all 0.3s ease;" onclick="document.getElementById('category_image').click()">
                            <div id="previewContainer">
                                <i class="fas fa-cloud-upload-alt" style="font-size: 48px; color: var(--gray-400); margin-bottom: 12px;"></i>
                                <p class="mb-1" style="color: var(--text-secondary);">Click to upload category image</p>
                                <small class="text-muted">PNG, JPG, GIF, WEBP (Max 2MB)</small>
                            </div>
                            <img id="preview" src="" alt="Preview" style="display: none; max-width: 100%; max-height: 200px; border-radius: 12px; margin-bottom: 12px;">
                        </div>
                        <input type="file" name="image" id="category_image" class="d-none" accept="image/*" onchange="previewImage(this)">
                    </div>
                    <div class="form-group mb-4">
                        <label class="form-label">
                            <i class="fas fa-palette me-2" style="color: var(--purple);"></i>Color (Optional)
                        </label>
                        <input type="color" name="color" class="form-control form-control-color" value="#6366f1" style="border-radius: 14px; height: 50px; cursor: pointer;">
                    </div>
                    <div class="form-group mb-4">
                        <label class="form-label">
                            <i class="fas fa-align-left me-2" style="color: var(--info);"></i>Description
                        </label>
                        <textarea name="description" class="form-control" rows="4" placeholder="Enter category description (optional)" style="border-radius: 14px; padding: 16px;"></textarea>
                    </div>
                    <hr class="my-5" style="border-top: 2px dashed var(--border-color);">
                    <div class="d-flex gap-3">
                        <button type="submit" class="btn btn-success btn-lg" style="border-radius: 14px; padding: 16px 32px;">
                            <i class="fas fa-save me-2"></i>Create Category
                        </button>
                        <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary btn-lg" style="border-radius: 14px; padding: 16px 32px;">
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
