@extends('layouts.main')

@section('title', 'Daily Report')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Daily Sales Report</h1>
        <p class="page-subtitle">View sales summary for {{ $date }}</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('reports.daily') }}" class="btn btn-primary">
            <i class="fas fa-calendar-day"></i> Daily
        </a>
        <a href="{{ route('reports.monthly') }}" class="btn btn-outline-secondary">
            <i class="fas fa-calendar-alt"></i> Monthly
        </a>
        <button onclick="window.print()" class="btn btn-secondary">
            <i class="fas fa-print"></i> Print
        </button>
    </div>
</div>

<div class="card mb-4 animate-fade-in">
    <div class="card-body">
        <form method="GET" class="d-flex align-items-center gap-3">
            <label class="form-label mb-0"><i class="fas fa-calendar me-1"></i>Select Date:</label>
            <input type="date" name="date" class="form-control" style="width: 200px;" value="{{ $date }}">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-eye me-1"></i> View Report
            </button>
        </form>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="stats-card primary animate-fade-in">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stats-icon">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                    <div class="stats-label">Total Sales</div>
                    <div class="stats-value">${{ number_format($totalSales, 2) }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stats-card success animate-fade-in" style="animation-delay: 0.1s;">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stats-icon">
                        <i class="fas fa-shopping-bag"></i>
                    </div>
                    <div class="stats-label">Total Orders</div>
                    <div class="stats-value">{{ $totalOrders }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stats-card info animate-fade-in" style="animation-delay: 0.2s;">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stats-icon">
                        <i class="fas fa-boxes"></i>
                    </div>
                    <div class="stats-label">Items Sold</div>
                    <div class="stats-value">{{ $totalItems }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card animate-fade-in" style="animation-delay: 0.3s;">
            <div class="card-header">
                <i class="fas fa-trophy"></i> Top Selling Products
            </div>
            <div class="card-body p-0">
                <table class="table">
                    <thead>
                        <tr>
                            <th><i class="fas fa-box me-1"></i>Product</th>
                            <th><i class="fas fa-sort-numeric-up me-1"></i>Qty Sold</th>
                            <th><i class="fas fa-dollar-sign me-1"></i>Revenue</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($topProducts as $item)
                            <tr>
                                <td class="fw-medium">{{ $item->product->name }}</td>
                                <td><span class="badge badge-primary">{{ $item->total_quantity }}</span></td>
                                <td class="fw-bold text-success">${{ number_format($item->total_revenue, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center py-4">
                                    <div class="text-muted">
                                        <i class="fas fa-inbox fa-2x mb-2"></i>
                                        <p class="mb-0">No sales data</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card animate-fade-in" style="animation-delay: 0.4s;">
            <div class="card-header">
                <i class="fas fa-list"></i> Orders on {{ $date }}
            </div>
            <div class="card-body p-0">
                <table class="table">
                    <thead>
                        <tr>
                            <th><i class="fas fa-hashtag me-1"></i>Order #</th>
                            <th><i class="fas fa-user me-1"></i>Customer</th>
                            <th><i class="fas fa-user-tie me-1"></i>User</th>
                            <th><i class="fas fa-dollar-sign me-1"></i>Total</th>
                            <th><i class="fas fa-clock me-1"></i>Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $order)
                            <tr>
                                <td><span class="badge badge-secondary">{{ $order->order_number }}</span></td>
                                <td>{{ $order->customer?->name ?? 'Walk-in' }}</td>
                                <td>{{ $order->user->name }}</td>
                                <td class="fw-bold text-primary">${{ number_format($order->total, 2) }}</td>
                                <td class="text-muted">{{ $order->created_at->format('H:i:s') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4">
                                    <div class="text-muted">
                                        <i class="fas fa-receipt fa-2x mb-2"></i>
                                        <p class="mb-0">No orders</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
