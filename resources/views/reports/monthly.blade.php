@extends('layouts.main')

@section('title', 'Monthly Report')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Monthly Sales Report</h1>
        <p class="page-subtitle">{{ date('F Y', mktime(0, 0, 0, $month, 1, $year)) }}</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('reports.daily') }}" class="btn btn-outline-secondary">
            <i class="fas fa-calendar-day"></i> Daily
        </a>
        <a href="{{ route('reports.monthly') }}" class="btn btn-primary">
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
            <label class="form-label mb-0"><i class="fas fa-calendar me-1"></i>Select Month:</label>
            <select name="year" class="form-select" style="width: 120px;">
                @for($y = date('Y'); $y >= date('Y') - 5; $y--)
                    <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endfor
            </select>
            <select name="month" class="form-select" style="width: 150px;">
                @for($m = 1; $m <= 12; $m++)
                    <option value="{{ str_pad($m, 2, '0', STR_PAD_LEFT) }}" {{ $month == str_pad($m, 2, '0', STR_PAD_LEFT) ? 'selected' : '' }}>
                        {{ date('F', mktime(0, 0, 0, $m, 1)) }}
                    </option>
                @endfor
            </select>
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
    <div class="col-lg-8">
        <div class="card animate-fade-in" style="animation-delay: 0.3s;">
            <div class="card-header">
                <i class="fas fa-chart-bar"></i> Daily Sales Breakdown
            </div>
            <div class="card-body">
                <canvas id="dailyChart" height="200"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card animate-fade-in" style="animation-delay: 0.4s;">
            <div class="card-header">
                <i class="fas fa-trophy"></i> Top Products
            </div>
            <div class="card-body p-0">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Qty</th>
                            <th>Revenue</th>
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
                                        <p class="mb-0">No data</p>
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

<div class="card mt-4 animate-fade-in" style="animation-delay: 0.5s;">
    <div class="card-header">
        <i class="fas fa-list"></i> Orders in {{ date('F Y', mktime(0, 0, 0, $month, 1, $year)) }}
    </div>
    <div class="card-body p-0">
        <table class="table">
            <thead>
                <tr>
                    <th><i class="fas fa-hashtag me-1"></i>Order #</th>
                    <th><i class="fas fa-user me-1"></i>Customer</th>
                    <th><i class="fas fa-user-tie me-1"></i>User</th>
                    <th><i class="fas fa-dollar-sign me-1"></i>Total</th>
                    <th><i class="fas fa-calendar me-1"></i>Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td><span class="badge badge-secondary">{{ $order->order_number }}</span></td>
                        <td>{{ $order->customer?->name ?? 'Walk-in' }}</td>
                        <td>{{ $order->user->name }}</td>
                        <td class="fw-bold text-primary">${{ number_format($order->total, 2) }}</td>
                        <td class="text-muted">{{ $order->created_at->format('Y-m-d H:i') }}</td>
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
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const dailyData = @json($dailyData);
new Chart(document.getElementById('dailyChart'), {
    type: 'bar',
    data: {
        labels: dailyData.map(d => d.date),
        datasets: [{
            label: 'Sales ($)',
            data: dailyData.map(d => d.daily_total),
            backgroundColor: 'rgba(99, 102, 241, 0.8)',
            borderRadius: 8,
            borderSkipped: false
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false },
            tooltip: {
                backgroundColor: '#0f172a',
                titleFont: { size: 14, weight: '600' },
                bodyFont: { size: 13 },
                padding: 12,
                cornerRadius: 10,
                callbacks: {
                    label: function(context) {
                        return '$' + context.parsed.y.toFixed(2);
                    }
                }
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
                ticks: { font: { size: 11 } }
            }
        }
    }
});
</script>
@endsection
