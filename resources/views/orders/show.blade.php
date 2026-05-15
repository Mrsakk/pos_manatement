@extends('layouts.main')

@section('title', 'Order Details')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Order #{{ $order->order_number }} 🧾</h1>
        <p class="page-subtitle">View order details and payment information</p>
    </div>
    <div class="d-flex gap-3">
        <button onclick="window.print()" class="btn btn-primary" style="border-radius: 14px; padding: 14px 24px;">
            <i class="fas fa-print me-2"></i> Print Receipt
        </button>
        <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary" style="border-radius: 14px; padding: 14px 24px;">
            <i class="fas fa-arrow-left me-2"></i> Back
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card h-100 animate-fade-in" style="border-radius: 24px; overflow: hidden;">
            <div class="card-header" style="background: linear-gradient(135deg, #f8fafc, #e2e8f0); padding: 24px;">
                <span><i class="fas fa-info-circle" style="color: var(--primary);"></i> Order Information</span>
            </div>
            <div class="card-body" style="padding: 28px;">
                <div class="info-section">
                    <div class="info-row">
                        <div class="info-icon" style="background: linear-gradient(135deg, var(--primary), var(--purple));">
                            <i class="fas fa-hashtag"></i>
                        </div>
                        <div class="info-content">
                            <div class="info-label">Order Number</div>
                            <div class="info-value">{{ $order->order_number }}</div>
                        </div>
                    </div>
                    <div class="info-row">
                        <div class="info-icon" style="background: linear-gradient(135deg, var(--info), #0891b2);">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="info-content">
                            <div class="info-label">Date & Time</div>
                            <div class="info-value">{{ $order->created_at->format('M d, Y h:i A') }}</div>
                        </div>
                    </div>
                    <div class="info-row">
                        <div class="info-icon" style="background: linear-gradient(135deg, var(--success), #059669);">
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="info-content">
                            <div class="info-label">Customer</div>
                            <div class="info-value">
                                @if($order->customer)
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="avatar avatar-sm avatar-success">{{ substr($order->customer->name, 0, 1) }}</div>
                                        {{ $order->customer->name }}
                                    </div>
                                @else
                                    <span class="badge badge-secondary">Walk-in Customer</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="info-row">
                        <div class="info-icon" style="background: linear-gradient(135deg, var(--warning), #d97706);">
                            <i class="fas fa-user-tie"></i>
                        </div>
                        <div class="info-content">
                            <div class="info-label">Cashier</div>
                            <div class="info-value">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="avatar avatar-sm avatar-primary">{{ substr($order->user->name, 0, 1) }}</div>
                                    {{ $order->user->name }}
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="info-row">
                        <div class="info-icon" style="background: linear-gradient(135deg, var(--purple), #7c3aed);">
                            <i class="fas fa-credit-card"></i>
                        </div>
                        <div class="info-content">
                            <div class="info-label">Payment Method</div>
                            <div class="info-value">
                                @if($order->payment_method == 'cash')
                                    <span class="payment-badge payment-cash"><i class="fas fa-money-bill-wave me-1"></i>Cash</span>
                                @elseif($order->payment_method == 'card')
                                    <span class="payment-badge payment-card"><i class="fas fa-credit-card me-1"></i>Card</span>
                                @else
                                    <span class="payment-badge payment-transfer"><i class="fas fa-university me-1"></i>Transfer</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="info-row border-0">
                        <div class="info-icon" style="background: linear-gradient(135deg, var(--danger), #dc2626);">
                            <i class="fas fa-flag"></i>
                        </div>
                        <div class="info-content">
                            <div class="info-label">Status</div>
                            <div class="info-value">
                                <span class="status-badge status-{{ $order->status }}">
                                    @if($order->status == 'completed')
                                        <i class="fas fa-check-circle me-1"></i>Completed
                                    @else
                                        <i class="fas fa-clock me-1"></i>Pending
                                    @endif
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card h-100 animate-fade-in" style="animation-delay: 0.1s; border-radius: 24px; overflow: hidden;">
            <div class="card-header" style="background: linear-gradient(135deg, #f8fafc, #e2e8f0); padding: 24px;">
                <span><i class="fas fa-wallet" style="color: var(--success);"></i> Payment Summary</span>
            </div>
            <div class="card-body" style="padding: 28px;">
                <div class="payment-card">
                    <div class="payment-row">
                        <span class="payment-label"><i class="fas fa-shopping-basket me-2" style="color: var(--primary);"></i>Subtotal</span>
                        <span class="payment-value">${{ number_format($order->subtotal, 2) }}</span>
                    </div>
                    <div class="payment-row">
                        <span class="payment-label"><i class="fas fa-percent me-2" style="color: var(--danger);"></i>Discount</span>
                        <span class="payment-value text-danger">-${{ number_format($order->discount, 2) }}</span>
                    </div>
                    <div class="payment-divider"></div>
                    <div class="payment-row total-row">
                        <span class="payment-label"><i class="fas fa-total me-2"></i>Total</span>
                        <span class="payment-total">${{ number_format($order->total, 2) }}</span>
                    </div>
                    <div class="payment-divider"></div>
                    <div class="payment-row">
                        <span class="payment-label"><i class="fas fa-money-bill-wave me-2" style="color: var(--success);"></i>Paid Amount</span>
                        <span class="payment-value">${{ number_format($order->paid_amount, 2) }}</span>
                    </div>
                    <div class="payment-row">
                        <span class="payment-label"><i class="fas fa-coins me-2" style="color: var(--warning);"></i>Change</span>
                        <span class="payment-change">${{ number_format($order->change_amount, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card mt-4 animate-fade-in" style="animation-delay: 0.2s; border-radius: 24px; overflow: hidden;">
    <div class="card-header" style="background: linear-gradient(135deg: #f8fafc, #e2e8f0); padding: 24px;">
        <span><i class="fas fa-shopping-basket" style="color: var(--warning);"></i> Order Items ({{ $order->details->count() }} items)</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th><i class="fas fa-box me-1" style="color: var(--primary);"></i>Product</th>
                        <th><i class="fas fa-dollar-sign me-1" style="color: var(--primary);"></i>Unit Price</th>
                        <th><i class="fas fa-sort-numeric-up me-1" style="color: var(--primary);"></i>Quantity</th>
                        <th><i class="fas fa-calculator me-1" style="color: var(--primary);"></i>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($order->details as $detail)
                        <tr class="order-item-row">
                            <td class="fw-medium">
                                <div class="product-info">
                                    @if($detail->product->image)
                                        <img src="{{ asset('images/products/' . $detail->product->image) }}" alt="{{ $detail->product->name }}" 
                                             class="product-thumb">
                                    @else
                                        <div class="product-thumb-placeholder">
                                            <i class="fas fa-box"></i>
                                        </div>
                                    @endif
                                    <span>{{ $detail->product->name }}</span>
                                </div>
                            </td>
                            <td class="item-price">${{ number_format($detail->unit_price, 2) }}</td>
                            <td>
                                <span class="quantity-badge">{{ $detail->quantity }}</span>
                            </td>
                            <td class="fw-bold item-subtotal">${{ number_format($detail->subtotal, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-5">
                                <div class="empty-state">
                                    <div class="empty-state-icon">
                                        <i class="fas fa-inbox"></i>
                                    </div>
                                    <div class="empty-state-title">No items found</div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
.info-section {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.info-row {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 16px;
    background: linear-gradient(135deg, var(--gray-50), var(--gray-100));
    border-radius: 16px;
    border-bottom: 2px solid var(--border-color);
    transition: all 0.3s ease;
}

.info-row:hover {
    transform: translateX(4px);
    border-bottom-color: var(--primary);
}

.info-icon {
    width: 50px;
    height: 50px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 18px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

.info-content {
    flex: 1;
}

.info-label {
    font-size: 12px;
    color: var(--text-secondary);
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 4px;
}

.info-value {
    font-size: 16px;
    font-weight: 700;
    color: var(--text-primary);
}

.payment-card {
    background: linear-gradient(145deg, #ffffff, #f8fafc);
    border-radius: 20px;
    padding: 24px;
    border: 2px solid var(--border-color);
}

.payment-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 14px 0;
}

.payment-label {
    font-size: 15px;
    color: var(--text-secondary);
    font-weight: 500;
}

.payment-value {
    font-size: 16px;
    font-weight: 700;
    color: var(--text-primary);
}

.payment-divider {
    height: 2px;
    background: linear-gradient(90deg, var(--border-color), transparent);
    margin: 8px 0;
}

.total-row {
    padding: 20px 0;
}

.payment-total {
    font-size: 28px;
    font-weight: 900;
    background: linear-gradient(135deg, var(--primary), var(--purple));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.payment-change {
    font-size: 22px;
    font-weight: 800;
    color: var(--success);
}

.order-item-row {
    transition: all 0.3s ease;
}

.order-item-row:hover {
    background: linear-gradient(135deg, rgba(99,102,241,0.05), rgba(139,92,246,0.02));
    transform: translateX(4px);
}

.product-info {
    display: flex;
    align-items: center;
    gap: 14px;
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

.item-price {
    font-weight: 600;
    color: var(--text-primary);
}

.quantity-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 36px;
    height: 36px;
    background: linear-gradient(135deg, var(--primary), var(--purple));
    color: white;
    border-radius: 10px;
    font-weight: 700;
    font-size: 14px;
}

.item-subtotal {
    font-size: 17px;
    color: var(--success);
}

.payment-badge {
    padding: 8px 16px;
    border-radius: 25px;
    font-size: 13px;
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
    padding: 8px 16px;
    border-radius: 25px;
    font-size: 13px;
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

@media print {
    .btn, .page-header {
        display: none !important;
    }
    
    .card {
        box-shadow: none !important;
        border: 1px solid #ddd !important;
    }
}
</style>
@endsection
