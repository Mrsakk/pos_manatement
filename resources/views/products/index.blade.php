@extends('layouts.main')

@section('title', 'Products')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Products 📦</h1>
        <p class="page-subtitle">Manage your product inventory</p>
    </div>
    <a href="{{ route('products.create') }}" class="btn btn-primary" style="border-radius: 14px; padding: 14px 28px;">
        <i class="fas fa-plus me-2"></i> Add Product
    </a>
</div>

<div class="card animate-fade-in" style="border-radius: 24px; overflow: hidden;">
    <div class="card-header d-flex justify-content-between align-items-center" style="background: linear-gradient(135deg, #f8fafc, #e2e8f0); padding: 24px;">
        <span><i class="fas fa-box" style="color: var(--primary);"></i> Product List</span>
        <span class="badge badge-primary px-3 py-2"><i class="fas fa-boxes me-1"></i>{{ $products->total() }} Products</span>
    </div>
    <div class="card-body" style="padding: 28px;">
        <form method="GET" class="mb-4">
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-text" style="border-radius: 14px 0 0 14px;"><i class="fas fa-search" style="color: var(--primary);"></i></span>
                        <input type="text" name="search" class="form-control" placeholder="Search products..." value="{{ $search }}" style="border-radius: 0 14px 14px 0;">
                    </div>
                </div>
                <div class="col-md-4">
                    <select name="category" class="form-select" style="border-radius: 14px;">
                        <option value="">All Categories</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ $categoryId == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100" style="border-radius: 14px; padding: 14px;">
                        <i class="fas fa-filter me-2"></i> Filter
                    </button>
                </div>
                <div class="col-md-2">
                    <a href="{{ route('products.index') }}" class="btn btn-outline-secondary w-100" style="border-radius: 14px; padding: 14px;">
                        <i class="fas fa-redo me-2"></i> Reset
                    </a>
                </div>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th><i class="fas fa-code me-1" style="color: var(--primary);"></i>Code</th>
                        <th><i class="fas fa-box me-1" style="color: var(--primary);"></i>Name</th>
                        <th><i class="fas fa-tag me-1" style="color: var(--primary);"></i>Category</th>
                        <th><i class="fas fa-dollar-sign me-1" style="color: var(--primary);"></i>Price</th>
                        <th><i class="fas fa-cubes me-1" style="color: var(--primary);"></i>Stock</th>
                        <th><i class="fas fa-image me-1" style="color: var(--primary);"></i>Image</th>
                        <th><i class="fas fa-cog me-1" style="color: var(--primary);"></i>Actions</th>
                    </tr>
                </thead>
                
                <tbody>
                    @forelse($products as $product)
                        <tr class="product-row animate-fade-in">
                            <td>
                                <span class="product-code">{{ $product->product_code }}</span>
                            </td>
                            <td class="fw-bold product-name">{{ $product->name }}</td>
                            <td>
                                <span class="category-badge">
                                    <i class="fas fa-tag me-1"></i>{{ $product->category->name }}
                                </span>
                            </td>
                            <td class="fw-bold product-price">${{ number_format($product->price, 2) }}</td>
                            <td>
                                @if($product->stock_quantity <= 5)
                                    <span class="stock-badge stock-low">
                                        <i class="fas fa-exclamation-triangle me-1"></i>{{ $product->stock_quantity }} Low
                                    </span>
                                @elseif($product->stock_quantity <= 20)
                                    <span class="stock-badge stock-medium">
                                        <i class="fas fa-info-circle me-1"></i>{{ $product->stock_quantity }} Medium
                                    </span>
                                @else
                                    <span class="stock-badge stock-good">
                                        <i class="fas fa-check-circle me-1"></i>{{ $product->stock_quantity }} Good
                                    </span>
                                @endif
                            </td>
                            <td>
                                @if($product->image)
                                    <img src="{{ asset('images/products/' . $product->image) }}" alt="{{ $product->name }}" 
                                         class="product-thumb">
                                @else
                                    <div class="product-thumb-placeholder">
                                        <i class="fas fa-image"></i>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('products.edit', $product->id) }}" class="btn-action btn-edit" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-action btn-delete" title="Delete"
                                            onclick="return confirm('Are you sure you want to delete this product?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="empty-state">
                                    <div class="empty-state-icon">
                                        <i class="fas fa-box-open"></i>
                                    </div>
                                    <div class="empty-state-title">No products found</div>
                                    <div class="empty-state-text">Try adjusting your search or filter to find what you're looking for.</div>
                                    <a href="{{ route('products.create') }}" class="btn btn-primary" style="border-radius: 14px; padding: 14px 28px;">
                                        <i class="fas fa-plus me-2"></i>Add First Product
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($products->hasPages())
            <div class="d-flex justify-content-center mt-5 pt-4" style="border-top: 2px dashed var(--border-color);">
                {{ $products->withQueryString()->links() }}
            </div>
        @endif
    </div>
</div>

<style>
.product-row {
    transition: all 0.3s ease;
}

.product-row:hover {
    background: linear-gradient(135deg, rgba(99,102,241,0.05), rgba(139,92,246,0.02));
    transform: translateX(4px);
}

.product-code {
    font-weight: 700;
    color: var(--primary);
    font-size: 13px;
}

.product-name {
    font-size: 15px;
}

.product-price {
    font-size: 18px;
    background: linear-gradient(135deg, var(--primary), var(--purple));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.category-badge {
    padding: 6px 12px;
    background: linear-gradient(135deg, rgba(139,92,246,0.15), rgba(139,92,246,0.05));
    color: var(--purple);
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
}

.stock-badge {
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
}

.stock-low {
    background: linear-gradient(135deg, rgba(239,68,68,0.15), rgba(239,68,68,0.05));
    color: var(--danger);
}

.stock-medium {
    background: linear-gradient(135deg, rgba(245,158,11,0.15), rgba(245,158,11,0.05));
    color: var(--warning);
}

.stock-good {
    background: linear-gradient(135deg, rgba(16,185,129,0.15), rgba(16,185,129,0.05));
    color: var(--success);
}

.product-thumb {
    width: 50px;
    height: 50px;
    border-radius: 12px;
    object-fit: cover;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.product-thumb-placeholder {
    width: 50px;
    height: 50px;
    border-radius: 12px;
    background: linear-gradient(135deg, var(--gray-100), var(--gray-200));
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--gray-400);
    font-size: 20px;
}

.btn-action {
    width: 38px;
    height: 38px;
    border-radius: 12px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: none;
    transition: all 0.3s ease;
    margin-right: 6px;
}

.btn-edit {
    background: linear-gradient(135deg, var(--primary), var(--purple));
    color: white;
}

.btn-edit:hover {
    transform: scale(1.1);
    box-shadow: 0 8px 20px rgba(99, 102, 241, 0.4);
    color: white;
}

.btn-delete {
    background: linear-gradient(135deg, var(--danger), #dc2626);
    color: white;
}

.btn-delete:hover {
    transform: scale(1.1);
    box-shadow: 0 8px 20px rgba(239, 68, 68, 0.4);
    color: white;
}
</style>
@endsection
