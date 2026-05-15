@extends('layouts.main')

@section('title', 'Customers')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Customers 👥</h1>
        <p class="page-subtitle">Manage your customer database</p>
    </div>
    <a href="{{ route('customers.create') }}" class="btn btn-primary" style="border-radius: 14px; padding: 14px 28px;">
        <i class="fas fa-plus me-2"></i> Add Customer
    </a>
</div>

<div class="row g-4">
    @forelse($customers as $customer)
    <div class="col-md-6 col-lg-4 animate-fade-in">
        <div class="customer-card">
            <div class="customer-header">
                @if($customer->image)
                    <img src="{{ Storage::url($customer->image) }}" alt="{{ $customer->name }}" class="customer-avatar-img">
                @else
                    <div class="customer-avatar" style="background: linear-gradient(135deg, {{ $customer->gender == 'Male' ? 'var(--info)' : ($customer->gender == 'Female' ? 'var(--danger)' : 'var(--gray-400)') }}, {{ $customer->gender == 'Male' ? '#0891b2' : ($customer->gender == 'Female' ? '#dc2626' : '#94a3b8') }});">
                        {{ substr($customer->name, 0, 1) }}
                    </div>
                @endif
                <div class="customer-info">
                    <h4 class="customer-name">{{ $customer->name }}</h4>
                    <span class="customer-code">{{ $customer->customer_code }}</span>
                </div>
                @if($customer->gender == 'Male')
                    <span class="gender-badge gender-male"><i class="fas fa-mars"></i></span>
                @elseif($customer->gender == 'Female')
                    <span class="gender-badge gender-female"><i class="fas fa-venus"></i></span>
                @endif
            </div>
            <div class="customer-body">
                <div class="customer-detail">
                    <i class="fas fa-phone"></i>
                    <span>{{ $customer->phone ?? 'No phone' }}</span>
                </div>
                <div class="customer-detail">
                    <i class="fas fa-envelope"></i>
                    <span>{{ Str::limit($customer->email ?? 'No email', 25) }}</span>
                </div>
                <div class="customer-detail">
                    <i class="fas fa-map-marker-alt"></i>
                    <span>{{ Str::limit($customer->address ?? 'No address', 30) }}</span>
                </div>
            </div>
            <div class="customer-footer">
                <div class="customer-stat">
                    <i class="fas fa-shopping-bag" style="color: var(--primary);"></i>
                    <span>{{ $customer->orders->count() }} Orders</span>
                </div>
                <div class="customer-actions">
                    <a href="{{ route('customers.edit', $customer->id) }}" class="btn-action-sm btn-edit" title="Edit">
                        <i class="fas fa-edit"></i>
                    </a>
                    <form action="{{ route('customers.destroy', $customer->id) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn-action-sm btn-delete" title="Delete"
                                onclick="return confirm('Are you sure you want to delete this customer?')">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="empty-state">
            <div class="empty-state-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="empty-state-title">No customers found</div>
            <div class="empty-state-text">Add your first customer to start tracking</div>
            <a href="{{ route('customers.create') }}" class="btn btn-primary" style="border-radius: 14px; padding: 14px 28px;">
                <i class="fas fa-plus me-2"></i>Add Customer
            </a>
        </div>
    </div>
    @endforelse
</div>

@if($customers->hasPages())
<div class="d-flex justify-content-center mt-5">
    {{ $customers->links() }}
</div>
@endif

<style>
.customer-card {
    background: var(--bg-card);
    border-radius: 20px;
    border: 1px solid var(--border-color);
    overflow: hidden;
    transition: all 0.4s ease;
}

.customer-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.1);
}

.customer-header {
    padding: 20px;
    background: linear-gradient(135deg, var(--gray-50), var(--gray-100));
    display: flex;
    align-items: center;
    gap: 14px;
    position: relative;
}

.customer-avatar {
    width: 56px;
    height: 56px;
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 22px;
    font-weight: 700;
    box-shadow: 0 6px 16px rgba(0,0,0,0.15);
}

.customer-avatar-img {
    width: 56px;
    height: 56px;
    border-radius: 16px;
    object-fit: cover;
    box-shadow: 0 6px 16px rgba(0,0,0,0.15);
}

.customer-info {
    flex: 1;
}

.customer-name {
    font-size: 17px;
    font-weight: 700;
    color: var(--text-primary);
    margin: 0 0 4px;
}

.customer-code {
    font-size: 12px;
    color: var(--text-secondary);
    font-weight: 500;
}

.gender-badge {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
}

.gender-male {
    background: linear-gradient(135deg, rgba(6,182,212,0.15), rgba(6,182,212,0.05));
    color: var(--info);
}

.gender-female {
    background: linear-gradient(135deg, rgba(239,68,68,0.15), rgba(239,68,68,0.05));
    color: var(--danger);
}

.customer-body {
    padding: 20px;
}

.customer-detail {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px 0;
    border-bottom: 1px solid var(--border-color);
}

.customer-detail:last-child {
    border-bottom: none;
}

.customer-detail i {
    width: 20px;
    color: var(--primary);
    font-size: 14px;
}

.customer-detail span {
    font-size: 14px;
    color: var(--text-secondary);
}

.customer-footer {
    padding: 16px 20px;
    background: linear-gradient(135deg, var(--gray-50), var(--gray-100));
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.customer-stat {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 14px;
    font-weight: 600;
    color: var(--text-primary);
}

.customer-actions {
    display: flex;
    gap: 8px;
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
