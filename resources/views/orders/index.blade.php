@extends('layouts.main')

@section('title', 'Orders')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Orders 🧾</h1>
        <p class="page-subtitle">View and manage all customer orders</p>
    </div>
    <div class="d-flex gap-3">
        <div class="order-stats-mini">
            <div class="stat-mini-item">
                <i class="fas fa-receipt" style="color: var(--primary);"></i>
                <span class="stat-mini-value">{{ $orders->total() }}</span>
                <span class="stat-mini-label">Total</span>
            </div>
        </div>
    </div>
</div>

<div class="card animate-fade-in" style="border-radius: 24px; overflow: hidden;">
    <div class="card-header d-flex justify-content-between align-items-center" style="background: linear-gradient(135deg, #f8fafc, #e2e8f0); padding: 24px;">
        <span><i class="fas fa-list" style="color: var(--primary);"></i> Order List</span>
        <span class="badge badge-primary px-3 py-2"><i class="fas fa-hashtag me-1"></i>{{ $orders->total() }} Orders</span>
    </div>
    <div class="card-body" style="padding: 28px;">
        <form method="GET" class="mb-4">
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-text" style="border-radius: 14px 0 0 14px;"><i class="fas fa-search" style="color: var(--primary);"></i></span>
                        <input type="text" name="search" class="form-control" placeholder="Search order number..." value="{{ $search }}" style="border-radius: 0 14px 14px 0;">
                    </div>
                </div>
                <div class="col-md-2">
                    <input type="date" name="date_from" class="form-control" value="{{ $dateFrom }}" style="border-radius: 14px;">
                </div>
                <div class="col-md-2">
                    <input type="date" name="date_to" class="form-control" value="{{ $dateTo }}" style="border-radius: 14px;">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100" style="border-radius: 14px; padding: 14px;">
                        <i class="fas fa-filter me-2"></i> Filter
                    </button>
                </div>
                <div class="col-md-2">
                    <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary w-100" style="border-radius: 14px; padding: 14px;">
                        <i class="fas fa-redo me-2"></i> Reset
                    </a>
                </div>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th><i class="fas fa-hashtag me-1" style="color: var(--primary);"></i>Order #</th>
                        <th><i class="fas fa-user me-1" style="color: var(--primary);"></i>Customer</th>
                        <th><i class="fas fa-user-tie me-1" style="color: var(--primary);"></i>Cashier</th>
                        <th><i class="fas fa-dollar-sign me-1" style="color: var(--primary);"></i>Total</th>
                        <th><i class="fas fa-credit-card me-1" style="color: var(--primary);"></i>Payment</th>
                        <th><i class="fas fa-info-circle me-1" style="color: var(--primary);"></i>Status</th>
                        <th><i class="fas fa-calendar me-1" style="color: var(--primary);"></i>Date</th>
                        <th><i class="fas fa-cog me-1" style="color: var(--primary);"></i>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr class="animate-fade-in order-row">
                            <td>
                                <span class="order-number">{{ $order->order_number }}</span>
                            </td>
                            <td class="fw-medium">
                                <div class="customer-info">
                                    <i class="fas fa-user-circle" style="color: var(--gray-400);"></i>
                                    {{ $order->customer?->name ?? 'Walk-in' }}
                                </div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="avatar avatar-sm avatar-primary">{{ substr($order->user->name, 0, 1) }}</div>
                                    <span class="fw-medium">{{ $order->user->name }}</span>
                                </div>
                            </td>
                            <td class="fw-bold order-total">${{ number_format($order->total, 2) }}</td>
                            <td>
                                <span class="payment-badge payment-{{ $order->payment_method }}">
                                    @if($order->payment_method == 'cash')
                                        <i class="fas fa-money-bill-wave me-1"></i>Cash
                                    @elseif($order->payment_method == 'card')
                                        <i class="fas fa-credit-card me-1"></i>Card
                                    @else
                                        <i class="fas fa-university me-1"></i>Transfer
                                    @endif
                                </span>
                            </td>
                            <td>
                                <span class="status-badge status-{{ $order->status }}">
                                    @if($order->status == 'completed')
                                        <i class="fas fa-check-circle me-1"></i>Completed
                                    @else
                                        <i class="fas fa-clock me-1"></i>Pending
                                    @endif
                                </span>
                            </td>
                            <td class="text-muted order-date">{{ $order->created_at->timezone('Asia/Phnom_Penh')->format('M d, Y H:i') }}</td>
                            <td>
                                <a href="{{ route('orders.show', $order->id) }}" class="btn btn-sm btn-view" title="View Details">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8">
                                <div class="empty-state">
                                    <div class="empty-state-icon">
                                        <i class="fas fa-receipt"></i>
                                    </div>
                                    <div class="empty-state-title">No orders found</div>
                                    <div class="empty-state-text">Start making sales to see orders here</div>
                                    <a href="{{ route('pos.index') }}" class="btn btn-primary" style="border-radius: 14px; padding: 14px 28px;">
                                        <i class="fas fa-cash-register me-2"></i>New Sale
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($orders->hasPages())
            <div class="d-flex justify-content-between align-items-center mt-5 pt-4 flex-wrap" style="gap: 16px; border-top: 2px dashed var(--border-color);">
                <div class="results-info">
                    <i class="fas fa-list me-2" style="color: var(--primary);"></i>
                    Showing <strong>{{ $orders->firstItem() ?? 0 }}</strong> to <strong>{{ $orders->lastItem() ?? 0 }}</strong> of <strong>{{ $orders->total() }}</strong> results
                </div>
                <nav>
                    <ul class="pagination pagination-lg mb-0">
                        @if($orders->onFirstPage())
                            <li class="page-item disabled"><span class="page-link">Previous</span></li>
                        @else
                            <li class="page-item"><a class="page-link" href="{{ $orders->previousPageUrl() }}"><i class="fas fa-chevron-left"></i></a></li>
                        @endif

                        @foreach($orders->getUrlRange(1, $orders->lastPage()) as $page => $url)
                            @if($page == $orders->currentPage())
                                <li class="page-item active"><span class="page-link">{{ $page }}</span></li>
                            @else
                                <li class="page-item"><a class="page-link" href="{{ $url }}">{{ $page }}</a></li>
                            @endif
                        @endforeach

                        @if($orders->hasMorePages())
                            <li class="page-item"><a class="page-link" href="{{ $orders->nextPageUrl() }}"><i class="fas fa-chevron-right"></i></a></li>
                        @else
                            <li class="page-item disabled"><span class="page-link">Next</span></li>
                        @endif
                    </ul>
                </nav>
            </div>
        @endif
    </div>
</div>

<style>
.order-stats-mini {
    display: flex;
    gap: 12px;
}

.stat-mini-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px 20px;
    background: var(--bg-card);
    border-radius: 16px;
    border: 1px solid var(--border-color);
}

.stat-mini-item i {
    font-size: 18px;
}

.stat-mini-value {
    font-size: 18px;
    font-weight: 800;
    color: var(--text-primary);
}

.stat-mini-label {
    font-size: 12px;
    color: var(--text-secondary);
    font-weight: 500;
}

.order-row {
    transition: all 0.3s ease;
}

.order-row:hover {
    background: linear-gradient(135deg, rgba(99,102,241,0.05), rgba(139,92,246,0.02));
    transform: translateX(4px);
}

.order-number {
    font-weight: 700;
    color: var(--primary);
    font-size: 14px;
}

.order-total {
    font-size: 18px;
    background: linear-gradient(135deg, var(--primary), var(--purple));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.order-date {
    font-size: 13px;
}

.customer-info {
    display: flex;
    align-items: center;
    gap: 8px;
}

.payment-badge {
    padding: 8px 14px;
    border-radius: 25px;
    font-size: 12px;
    font-weight: 600;
}

.payment-cash {
    background: linear-gradient(135deg, rgba(16,185,129,0.15), rgba(16,185,129,0.05));
    color: var(--success);
}

.payment-card {
    background: linear-gradient(135deg, rgba(6,182,212,0.15), rgba(6,182,212,0.05));
    color: var(--info);
}

.payment-transfer {
    background: linear-gradient(135deg, rgba(245,158,11,0.15), rgba(245,158,11,0.05));
    color: var(--warning);
}

.status-badge {
    padding: 8px 14px;
    border-radius: 25px;
    font-size: 12px;
    font-weight: 600;
}

.status-completed {
    background: linear-gradient(135deg, rgba(16,185,129,0.15), rgba(16,185,129,0.05));
    color: var(--success);
}

.status-pending {
    background: linear-gradient(135deg, rgba(245,158,11,0.15), rgba(245,158,11,0.05));
    color: var(--warning);
}

.btn-view {
    background: linear-gradient(135deg, var(--primary), var(--purple));
    color: white;
    border-radius: 12px;
    width: 38px;
    height: 38px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: none;
    transition: all 0.3s ease;
}

.btn-view:hover {
    transform: scale(1.1);
    box-shadow: 0 8px 20px rgba(99, 102, 241, 0.4);
    color: white;
}

.results-info {
    color: var(--text-secondary);
    font-size: 14px;
}

.pagination-lg .page-link {
    padding: 12px 18px;
    font-size: 15px;
    border-radius: 12px;
    margin: 0 2px;
}

.pagination-lg .page-item.active .page-link {
    background: linear-gradient(135deg, var(--primary), var(--purple));
    border-color: transparent;
}
</style>
@endsection
