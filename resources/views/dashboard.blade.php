@extends('layouts.main')

@section('title', 'Dashboard')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Welcome Back! 👋</h1>
        <p class="page-subtitle">Here's what's happening with your store today.</p>
    </div>
    <a href="{{ route('pos.index') }}" class="btn btn-primary" style="padding: 14px 28px; font-size: 15px; border-radius: 14px;">
        <i class="fas fa-plus me-2"></i> New Sale
    </a>
</div>

<div class="row g-4 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stats-card primary animate-fade-in" style="border-radius: 24px; padding: 28px; position: relative; overflow: hidden;">
            <div class="stats-card-bg-icon"><i class="fas fa-dollar-sign"></i></div>
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stats-icon" style="background: rgba(255,255,255,0.2); color: white;">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                    <div class="stats-label" style="color: rgba(255,255,255,0.7);">Sales Today</div>
                    <div class="stats-value" style="color: white; font-size: 36px;">${{ number_format($totalSalesToday, 2) }}</div>
                </div>
                <span class="badge" style="background: rgba(255,255,255,0.2); color: white;">
                    <i class="fas fa-arrow-up me-1"></i> Today
                </span>
            </div>
            <div class="stats-card-trend up">
                <i class="fas fa-chart-line me-1"></i> {{ $salesGrowth }}% from yesterday
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stats-card success animate-fade-in" style="animation-delay: 0.1s; border-radius: 24px; padding: 28px;">
            <div class="stats-card-bg-icon" style="color: rgba(16,185,129,0.15);"><i class="fas fa-shopping-bag"></i></div>
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stats-icon" style="background: rgba(16,185,129,0.15); color: var(--success);">
                        <i class="fas fa-shopping-bag"></i>
                    </div>
                    <div class="stats-label">Orders Today</div>
                    <div class="stats-value" style="font-size: 36px;">{{ $totalOrdersToday }}</div>
                </div>
                <span class="badge badge-success">
                    <i class="fas fa-arrow-up me-1"></i> {{ $ordersGrowth }}%
                </span>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stats-card warning animate-fade-in" style="animation-delay: 0.2s; border-radius: 24px; padding: 28px;">
            <div class="stats-card-bg-icon" style="color: rgba(245,158,11,0.15);"><i class="fas fa-box"></i></div>
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stats-icon" style="background: rgba(245,158,11,0.15); color: var(--warning);">
                        <i class="fas fa-box"></i>
                    </div>
                    <div class="stats-label">Total Products</div>
                    <div class="stats-value" style="font-size: 36px;">{{ $totalProducts }}</div>
                </div>
                <span class="badge badge-warning">
                    <i class="fas fa-boxes me-1"></i> Inventory
                </span>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stats-card info animate-fade-in" style="animation-delay: 0.3s; border-radius: 24px; padding: 28px;">
            <div class="stats-card-bg-icon" style="color: rgba(6,182,212,0.15);"><i class="fas fa-users"></i></div>
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stats-icon" style="background: rgba(6,182,212,0.15); color: var(--info);">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stats-label">Total Customers</div>
                    <div class="stats-value" style="font-size: 36px;">{{ $totalCustomers }}</div>
                </div>
                <span class="badge badge-info">
                    <i class="fas fa-user-friends me-1"></i> Registered
                </span>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card animate-fade-in" style="animation-delay: 0.4s; border-radius: 24px; overflow: hidden;">
            <div class="card-header" style="background: linear-gradient(135deg, #f8fafc, #e2e8f0); padding: 24px;">
                <span><i class="fas fa-chart-line" style="color: var(--primary);"></i> Sales Overview</span>
                <span class="badge badge-primary px-3 py-2"><i class="fas fa-calendar me-1"></i> Last 30 Days</span>
            </div>
            <div class="card-body" style="padding: 24px;">
                <canvas id="salesChart" height="280"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card animate-fade-in" style="animation-delay: 0.5s; border-radius: 24px; overflow: hidden;">
            <div class="card-header d-flex justify-content-between align-items-center" style="background: linear-gradient(135deg, #f8fafc, #e2e8f0); padding: 24px;">
                <span><i class="fas fa-history" style="color: var(--primary);"></i> Recent Orders</span>
                <a href="{{ route('orders.index') }}" class="btn btn-sm btn-primary">
                    View All
                </a>
            </div>
            <div class="card-body p-0" style="max-height: 380px; overflow-y: auto;">
                <div class="list-group list-group-flush">
                    @forelse($recentOrders as $order)
                        <a href="{{ route('orders.show', $order->id) }}" class="list-group-item" style="padding: 20px 24px;">
                            <div class="d-flex align-items-center gap-3">
                                <div class="avatar avatar-primary" style="width: 48px; height: 48px; font-size: 16px;">
                                    {{ substr($order->user->name, 0, 1) }}
                                </div>
                                <div class="flex-grow-1">
                                    <div class="fw-bold" style="font-size: 14px;">{{ $order->order_number }}</div>
                                    <small class="text-muted">{{ $order->customer?->name ?? 'Walk-in Customer' }}</small>
                                </div>
                                <div class="text-end">
                                    <div class="fw-bold" style="color: var(--primary); font-size: 15px;">${{ number_format($order->total, 2) }}</div>
                                    <small class="text-muted">{{ $order->created_at->format('H:i') }}</small>
                                </div>
                            </div>
                        </a>
                    @empty
                        <div class="empty-state" style="padding: 40px 20px;">
                            <div class="empty-state-icon" style="width: 64px; height: 64px; font-size: 28px;">
                                <i class="fas fa-inbox"></i>
                            </div>
                            <div class="empty-state-title">No orders yet</div>
                            <div class="empty-state-text">Start making sales to see them here</div>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mt-3">
    <div class="col-md-6">
        <div class="card animate-fade-in" style="animation-delay: 0.6s; border-radius: 24px; overflow: hidden;">
            <div class="card-header" style="background: linear-gradient(135deg, #f8fafc, #e2e8f0); padding: 24px;">
                <span><i class="fas fa-bolt" style="color: var(--warning);"></i> Quick Actions</span>
            </div>
            <div class="card-body" style="padding: 24px;">
                <div class="row g-4">
                    <div class="col-6">
                        <a href="{{ route('pos.index') }}" class="quick-action-card">
                            <div class="quick-action-icon" style="background: linear-gradient(135deg, var(--primary), var(--purple));">
                                <i class="fas fa-cash-register"></i>
                            </div>
                            <div class="quick-action-label">New Sale</div>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="{{ route('products.create') }}" class="quick-action-card">
                            <div class="quick-action-icon" style="background: linear-gradient(135deg, var(--success), #059669);">
                                <i class="fas fa-plus-circle"></i>
                            </div>
                            <div class="quick-action-label">Add Product</div>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="{{ route('customers.create') }}" class="quick-action-card">
                            <div class="quick-action-icon" style="background: linear-gradient(135deg, var(--info), #0891b2);">
                                <i class="fas fa-user-plus"></i>
                            </div>
                            <div class="quick-action-label">Add Customer</div>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="{{ route('reports.daily') }}" class="quick-action-card">
                            <div class="quick-action-icon" style="background: linear-gradient(135deg, var(--warning), #d97706);">
                                <i class="fas fa-chart-bar"></i>
                            </div>
                            <div class="quick-action-label">View Reports</div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card animate-fade-in" style="animation-delay: 0.7s; border-radius: 24px; overflow: hidden;">
            <div class="card-header" style="background: linear-gradient(135deg, #f8fafc, #e2e8f0); padding: 24px;">
                <span><i class="fas fa-server" style="color: var(--purple);"></i> System Status</span>
            </div>
            <div class="card-body" style="padding: 24px;">
                <div class="status-item mb-4">
                    <div class="d-flex align-items-center gap-4">
                        <div class="status-icon success">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div class="fw-bold">System Online</div>
                            <small class="text-muted">All services running normally</small>
                        </div>
                        <span class="badge badge-success px-3 py-2">Active</span>
                    </div>
                </div>
                <div class="status-item mb-4">
                    <div class="d-flex align-items-center gap-4">
                        <div class="status-icon info">
                            <i class="fas fa-database"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div class="fw-bold">Database</div>
                            <small class="text-muted">Connected successfully</small>
                        </div>
                        <span class="badge badge-success px-3 py-2">Connected</span>
                    </div>
                </div>
                <div class="status-item">
                    <div class="d-flex align-items-center gap-4">
                        <div class="status-icon purple">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div class="fw-bold">Server Time</div>
                            <small class="text-muted">{{ now()->format('h:i:s A') }}</small>
                        </div>
                        <span class="badge badge-primary px-3 py-2">{{ now()->format('T') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const salesData = @json($salesData);
    const labels = salesData.map(item => item.date);
    const data = salesData.map(item => item.total);

    const ctx = document.getElementById('salesChart').getContext('2d');
    
    const gradient = ctx.createLinearGradient(0, 0, 0, 400);
    gradient.addColorStop(0, 'rgba(99, 102, 241, 0.3)');
    gradient.addColorStop(1, 'rgba(99, 102, 241, 0)');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Sales',
                data: data,
                borderColor: '#6366f1',
                backgroundColor: gradient,
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointRadius: 4,
                pointBackgroundColor: '#6366f1',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointHoverRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#0f172a',
                    titleFont: { size: 14, weight: '600' },
                    bodyFont: { size: 13 },
                    padding: 12,
                    cornerRadius: 10,
                    displayColors: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: 'rgba(0,0,0,0.05)' },
                    ticks: { 
                        font: { size: 12 },
                        callback: value => '$' + value
                    }
                },
                x: {
                    grid: { display: false },
                    ticks: { font: { size: 12 } }
                }
            }
        }
    });
</script>
@endsection

<style>
.stats-card.primary {
    background: linear-gradient(135deg, var(--primary), var(--purple));
    border: none;
}

.stats-card.primary:hover {
    transform: translateY(-6px) scale(1.02);
}

.stats-card-bg-icon {
    position: absolute;
    right: -20px;
    bottom: -20px;
    font-size: 140px;
    opacity: 0.1;
    color: white;
    transform: rotate(-15deg);
    pointer-events: none;
}

.stats-card-trend {
    margin-top: 16px;
    padding: 8px 16px;
    background: rgba(255,255,255,0.15);
    border-radius: 30px;
    font-size: 13px;
    font-weight: 600;
    color: white;
    display: inline-flex;
    align-items: center;
}

.stats-card-trend.up {
    background: rgba(16,185,129,0.3);
}

.stats-card-trend.down {
    background: rgba(239,68,68,0.3);
}

.quick-action-card {
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 24px 16px;
    background: linear-gradient(145deg, #ffffff, #f8fafc);
    border-radius: 20px;
    text-decoration: none;
    transition: all 0.3s ease;
    border: 2px solid var(--border-color);
}

.quick-action-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 24px rgba(0,0,0,0.1);
    border-color: var(--primary);
    text-decoration: none;
}

.quick-action-icon {
    width: 64px;
    height: 64px;
    border-radius: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 26px;
    color: white;
    margin-bottom: 14px;
    box-shadow: 0 8px 16px rgba(0,0,0,0.15);
    transition: transform 0.3s ease;
}

.quick-action-card:hover .quick-action-icon {
    transform: scale(1.1) rotate(5deg);
}

.quick-action-label {
    font-size: 14px;
    font-weight: 700;
    color: var(--text-primary);
}

.status-item {
    padding: 20px;
    background: var(--gray-50);
    border-radius: 16px;
    transition: all 0.3s ease;
}

.status-item:hover {
    background: var(--gray-100);
    transform: translateX(4px);
}

.status-icon {
    width: 52px;
    height: 52px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
}

.status-icon.success {
    background: rgba(16,185,129,0.15);
    color: var(--success);
}

.status-icon.info {
    background: rgba(6,182,212,0.15);
    color: var(--info);
}

.status-icon.purple {
    background: rgba(139,92,246,0.15);
    color: var(--purple);
}

.list-group-item {
    border-bottom: 1px solid var(--border-color) !important;
    transition: all 0.2s ease;
}

.list-group-item:hover {
    background: rgba(99, 102, 241, 0.05) !important;
    transform: translateX(4px);
}

.list-group-item:last-child {
    border-bottom: none !important;
}

.stats-value {
    font-size: 32px;
    font-weight: 800;
    line-height: 1.1;
}
</style>
