@extends('layouts.main')

@section('title', 'Categories')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Categories 🏷️</h1>
        <p class="page-subtitle">Organize your products with categories</p>
    </div>
    <a href="{{ route('categories.create') }}" class="btn btn-primary" style="border-radius: 14px; padding: 14px 28px;">
        <i class="fas fa-plus me-2"></i> Add Category
    </a>
</div>

<div class="row g-4">
    @forelse($categories as $category)
    <div class="col-md-6 col-lg-4 animate-fade-in">
        <div class="category-card">
            @if($category->image)
                <div class="category-image">
                    <img src="{{ Storage::url($category->image) }}" alt="{{ $category->name }}">
                </div>
            @else
                <div class="category-icon" style="background: linear-gradient(135deg, {{ $category->color ?? 'var(--primary)' }}, {{ $category->color ?? 'var(--purple)' }});">
                    <i class="fas fa-tag"></i>
                </div>
            @endif
            <div class="category-content">
                <h4 class="category-name">{{ $category->name }}</h4>
                <p class="category-desc">{{ Str::limit($category->description, 60) ?? 'No description' }}</p>
                <div class="category-meta">
                    <span class="category-products">
                        <i class="fas fa-box"></i> {{ $category->products->count() }} Products
                    </span>
                    <span class="category-date">
                        <i class="fas fa-calendar"></i> {{ $category->created_at->format('M d, Y') }}
                    </span>
                </div>
            </div>
            <div class="category-actions">
                <a href="{{ route('categories.edit', $category->id) }}" class="btn-action-sm btn-edit" title="Edit">
                    <i class="fas fa-edit"></i>
                </a>
                <form action="{{ route('categories.destroy', $category->id) }}" method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn-action-sm btn-delete" title="Delete"
                            onclick="return confirm('Are you sure you want to delete this category?')">
                        <i class="fas fa-trash"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="empty-state">
            <div class="empty-state-icon">
                <i class="fas fa-tags"></i>
            </div>
            <div class="empty-state-title">No categories found</div>
            <div class="empty-state-text">Create your first category to organize products</div>
            <a href="{{ route('categories.create') }}" class="btn btn-primary" style="border-radius: 14px; padding: 14px 28px;">
                <i class="fas fa-plus me-2"></i>Add Category
            </a>
        </div>
    </div>
    @endforelse
</div>

@if($categories->hasPages())
<div class="d-flex justify-content-center mt-5">
    {{ $categories->links() }}
</div>
@endif

<style>
.category-card {
    background: var(--bg-card);
    border-radius: 20px;
    padding: 24px;
    border: 1px solid var(--border-color);
    transition: all 0.4s ease;
    position: relative;
    overflow: hidden;
}

.category-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, var(--primary), var(--purple));
    transform: scaleX(0);
    transition: transform 0.3s ease;
}

.category-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.1);
}

.category-card:hover::before {
    transform: scaleX(1);
}

.category-image {
    margin-bottom: 16px;
    border-radius: 12px;
    overflow: hidden;
    aspect-ratio: 1/1;
}

.category-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.category-icon {
    width: 60px;
    height: 60px;
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 24px;
    margin-bottom: 16px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
}

.category-content {
    flex: 1;
}

.category-name {
    font-size: 18px;
    font-weight: 700;
    color: var(--text-primary);
    margin-bottom: 8px;
}

.category-desc {
    font-size: 14px;
    color: var(--text-secondary);
    margin-bottom: 16px;
    line-height: 1.5;
}

.category-meta {
    display: flex;
    gap: 16px;
    flex-wrap: wrap;
}

.category-products,
.category-date {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 13px;
    color: var(--text-secondary);
    font-weight: 500;
}

.category-products i,
.category-date i {
    color: var(--primary);
}

.category-actions {
    display: flex;
    gap: 8px;
    margin-top: 16px;
    padding-top: 16px;
    border-top: 1px solid var(--border-color);
}

.btn-action-sm {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: none;
    transition: all 0.3s ease;
}

.btn-action-sm.btn-edit {
    background: linear-gradient(135deg, var(--primary), var(--purple));
    color: white;
}

.btn-action-sm.btn-edit:hover {
    transform: scale(1.1);
    box-shadow: 0 6px 16px rgba(99, 102, 241, 0.4);
    color: white;
}

.btn-action-sm.btn-delete {
    background: linear-gradient(135deg, var(--danger), #dc2626);
    color: white;
}

.btn-action-sm.btn-delete:hover {
    transform: scale(1.1);
    box-shadow: 0 6px 16px rgba(239, 68, 68, 0.4);
    color: white;
}
</style>
@endsection
