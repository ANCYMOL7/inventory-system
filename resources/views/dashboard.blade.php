@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<h1 class="mb-4">Dashboard</h1>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title text-muted">Total Products</h5>
                <p class="card-text display-6">{{ $totalProducts }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-warning">
            <div class="card-body">
                <h5 class="card-title text-warning">Low Stock Alerts</h5>
                <p class="card-text display-6">{{ $lowStockCount }}</p>
                @if($lowStockCount > 0)
                    <a href="{{ route('reports.index') }}#low-stock" class="btn btn-warning btn-sm">View</a>
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-danger">
            <div class="card-body">
                <h5 class="card-title text-danger">Out of Stock</h5>
                <p class="card-text display-6">{{ $outOfStockCount }}</p>
                @if($outOfStockCount > 0)
                    <a href="{{ route('products.index', ['low_stock' => 1]) }}" class="btn btn-danger btn-sm">View</a>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Recent Purchases</span>
                <a href="{{ route('purchases.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead><tr><th>#</th><th>Supplier</th><th>Date</th><th>Amount</th></tr></thead>
                    <tbody>
                        @forelse($recentPurchases as $p)
                            <tr>
                                <td><a href="{{ route('purchases.show', $p) }}">{{ $p->purchase_number }}</a></td>
                                <td>{{ $p->supplier_name }}</td>
                                <td>{{ $p->purchased_at->format('M d, Y') }}</td>
                                <td>{{ number_format($p->total_amount, 2) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted">No purchases yet</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Recent Sales</span>
                <a href="{{ route('sales.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead><tr><th>#</th><th>Customer</th><th>Date</th><th>Amount</th></tr></thead>
                    <tbody>
                        @forelse($recentSales as $s)
                            <tr>
                                <td><a href="{{ route('sales.show', $s) }}">{{ $s->sale_number }}</a></td>
                                <td>{{ $s->customer_name ?: '-' }}</td>
                                <td>{{ $s->sold_at->format('M d, Y') }}</td>
                                <td>{{ number_format($s->total_amount, 2) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted">No sales yet</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
