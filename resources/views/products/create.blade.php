@extends('layouts.main')

@section('title', 'Add Product')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Add Product 📦</h1>
        <p class="page-subtitle">Create a new product in your inventory</p>
    </div>
    <a href="{{ route('products.index') }}" class="btn btn-outline-secondary" style="border-radius: 14px; padding: 14px 24px;">
        <i class="fas fa-arrow-left me-2"></i> Back
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card animate-fade-in" style="border-radius: 24px; overflow: hidden;">
            <div class="card-header" style="background: linear-gradient(135deg, #f8fafc, #e2e8f0); padding: 24px;">
                <span><i class="fas fa-plus-circle" style="color: var(--success);"></i> New Product Information</span>
            </div>
            <div class="card-body" style="padding: 32px;">
                <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-code me-2" style="color: var(--primary);"></i>Product Code
                                </label>
                                <input type="text" name="product_code" class="form-control" required placeholder="e.g., PRD-001" style="border-radius: 14px; padding: 16px;">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-box me-2" style="color: var(--primary);"></i>Product Name
                                </label>
                                <input type="text" name="name" class="form-control" required placeholder="Enter product name" style="border-radius: 14px; padding: 16px;">
                            </div>
                        </div>
                    </div>
                    <div class="row g-4 mt-2">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-tag me-2" style="color: var(--primary);"></i>Category
                                </label>
                                <select name="category_id" class="form-select" required style="border-radius: 14px; padding: 16px;">
                                    <option value="">Select Category</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-dollar-sign me-2" style="color: var(--success);"></i>Price
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text" style="border-radius: 14px 0 0 14px; background: linear-gradient(135deg, var(--gray-100), var(--gray-200));">$</span>
                                    <input type="number" name="price" class="form-control" step="0.01" min="0" required placeholder="0.00" style="border-radius: 0 14px 14px 0; padding: 16px;">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row g-4 mt-2">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-cubes me-2" style="color: var(--warning);"></i>Stock Quantity
                                </label>
                                <input type="number" name="stock_quantity" class="form-control" min="0" required placeholder="0" style="border-radius: 14px; padding: 16px;">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-image me-2" style="color: var(--purple);"></i>Product Image
                                </label>
                                <input type="file" name="image" class="form-control" accept="image/*" style="border-radius: 14px; padding: 14px;">
                                <small class="text-muted mt-2 d-block">Max size: 2MB. Formats: JPG, PNG</small>
                            </div>
                        </div>
                    </div>
                    <div class="form-group mt-4">
                        <label class="form-label">
                            <i class="fas fa-align-left me-2" style="color: var(--info);"></i>Description
                        </label>
                        <textarea name="description" class="form-control" rows="4" placeholder="Enter product description (optional)" style="border-radius: 14px; padding: 16px;"></textarea>
                    </div>
                    <hr class="my-5" style="border-top: 2px dashed var(--border-color);">
                    <div class="d-flex gap-3">
                        <button type="submit" class="btn btn-success btn-lg" style="border-radius: 14px; padding: 16px 32px;">
                            <i class="fas fa-save me-2"></i>Create Product
                        </button>
                        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary btn-lg" style="border-radius: 14px; padding: 16px 32px;">
                            <i class="fas fa-times me-2"></i>Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
