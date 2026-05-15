@extends('layouts.main')

@section('title', 'Edit Product')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Edit Product 📦</h1>
        <p class="page-subtitle">Update product information</p>
    </div>
    <a href="{{ route('products.index') }}" class="btn btn-outline-secondary" style="border-radius: 14px; padding: 14px 24px;">
        <i class="fas fa-arrow-left me-2"></i> Back
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card animate-fade-in" style="border-radius: 24px; overflow: hidden;">
            <div class="card-header" style="background: linear-gradient(135deg, #f8fafc, #e2e8f0); padding: 24px;">
                <span><i class="fas fa-edit" style="color: var(--warning);"></i> Update Product Information</span>
            </div>
            <div class="card-body" style="padding: 32px;">
                <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf @method('PUT')
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-code me-2" style="color: var(--primary);"></i>Product Code
                                </label>
                                <input type="text" name="product_code" class="form-control" value="{{ $product->product_code }}" required style="border-radius: 14px; padding: 16px;">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-box me-2" style="color: var(--primary);"></i>Product Name
                                </label>
                                <input type="text" name="name" class="form-control" value="{{ $product->name }}" required style="border-radius: 14px; padding: 16px;">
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
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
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
                                    <input type="number" name="price" class="form-control" step="0.01" min="0" value="{{ $product->price }}" required style="border-radius: 0 14px 14px 0; padding: 16px;">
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
                                <input type="number" name="stock_quantity" class="form-control" min="0" value="{{ $product->stock_quantity }}" required style="border-radius: 14px; padding: 16px;">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-image me-2" style="color: var(--purple);"></i>Product Image
                                </label>
                                @if($product->image)
                                    <div class="mb-3">
                                        <img src="{{ asset('images/products/' . $product->image) }}" alt="{{ $product->name }}" 
                                             class="rounded" style="width: 80px; height: 80px; object-fit: cover; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
                                    </div>
                                @endif
                                <input type="file" name="image" class="form-control" accept="image/*" style="border-radius: 14px; padding: 14px;">
                                <small class="text-muted mt-2 d-block">Leave empty to keep current image</small>
                            </div>
                        </div>
                    </div>
                    <div class="form-group mt-4">
                        <label class="form-label">
                            <i class="fas fa-align-left me-2" style="color: var(--info);"></i>Description
                        </label>
                        <textarea name="description" class="form-control" rows="4" style="border-radius: 14px; padding: 16px;">{{ $product->description }}</textarea>
                    </div>
                    <hr class="my-5" style="border-top: 2px dashed var(--border-color);">
                    <div class="d-flex gap-3">
                        <button type="submit" class="btn btn-success btn-lg" style="border-radius: 14px; padding: 16px 32px;">
                            <i class="fas fa-save me-2"></i>Update Product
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
