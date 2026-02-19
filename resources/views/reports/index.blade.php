@extends('layouts.app')

@section('title', 'Reports')

@section('content')
<h1 class="mb-4">Reports Overview</h1>

<div id="low-stock" class="card mb-4">
    <div class="card-header bg-warning text-dark">Low Stock Alerts</div>
    <div class="card-body p-0">
        <table class="table mb-0">
            <thead><tr><th>Product</th><th>SKU</th><th>Current</th><th>Alert Level</th><th>Status</th></tr></thead>
            <tbody>
                @forelse($lowStockProducts as $p)
                    <tr class="{{ $p->isOutOfStock() ? 'table-danger' : '' }}">
                        <td><a href="{{ route('products.show', $p) }}">{{ $p->name }}</a></td>
                        <td>{{ $p->sku }}</td>
                        <td>{{ $p->current_stock }}</td>
                        <td>{{ $p->low_stock_alert }}</td>
                        <td>
                            @if($p->isOutOfStock()) <span class="badge bg-danger">Out of Stock</span>
                            @else <span class="badge bg-warning">Low Stock</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center py-3">No low stock products</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <div class="card-header">Purchases When Product Was Out of Stock</div>
    <div class="card-body p-0">
        <p class="px-3 pt-2 text-muted small">Count of products purchased when they were out of stock.</p>
        <table class="table mb-0">
            <thead><tr><th>Purchase</th><th>Product</th><th>Qty Purchased (OOS)</th><th>Date</th></tr></thead>
            <tbody>
                @forelse($outOfStockPurchases as $item)
                    <tr>
                        <td><a href="{{ route('purchases.show', $item->purchase) }}">{{ $item->purchase->purchase_number }}</a></td>
                        <td>{{ $item->product->name }}</td>
                        <td>{{ $item->quantity_when_out_of_stock }}</td>
                        <td>{{ $item->created_at->format('M d, Y') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center py-3">No out-of-stock purchases recorded</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    <a href="{{ route('reports.inventory') }}" class="btn btn-outline-primary">Inventory Report</a>
    <a href="{{ route('reports.sales') }}" class="btn btn-outline-primary">Sales Report</a>
    <a href="{{ route('reports.purchases') }}" class="btn btn-outline-primary">Purchases Report</a>
</div>
@endsection
