@extends('layouts.app')

@section('title', $product->name)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>{{ $product->name }}</h1>
    <div>
        <a href="{{ route('products.edit', $product) }}" class="btn btn-outline-primary">Edit</a>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card mb-3">
            <div class="card-header">Details</div>
            <div class="card-body">
                <p><strong>SKU:</strong> {{ $product->sku }}</p>
                <p><strong>Category:</strong> {{ $product->category ?: '-' }}</p>
                <p><strong>Unit:</strong> {{ $product->unit }}</p>
                <p><strong>Sale Price:</strong> {{ number_format($product->sale_price, 2) }}</p>
                <p><strong>Current Stock:</strong> <span class="{{ $product->isOutOfStock() ? 'text-danger' : ($product->isLowStock() ? 'text-warning' : '') }}">{{ $product->current_stock }} {{ $product->unit }}</span></p>
                <p><strong>Low Stock Alert:</strong> {{ $product->low_stock_alert }}</p>
                <p><strong>Costing:</strong> {{ $product->costing_method }}</p>
                @if($product->description)<p><strong>Description:</strong><br>{{ $product->description }}</p>@endif
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">Stock Batches (with quantity)</div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Batch</th><th>Qty</th><th>Unit Cost</th><th>Expiry</th></tr></thead>
                    <tbody>
                        @forelse($product->stockBatches as $b)
                            @if($b->quantity > 0)
                                <tr class="{{ $b->isExpired() ? 'table-danger' : '' }}">
                                    <td>{{ $b->batch_number ?: '-' }}</td>
                                    <td>{{ $b->quantity }}</td>
                                    <td>{{ number_format($b->unit_cost, 2) }}</td>
                                    <td>{{ $b->expiry_date ? $b->expiry_date->format('Y-m-d') : '-' }}</td>
                                </tr>
                            @endif
                        @empty
                            <tr><td colspan="4" class="text-center text-muted">No stock batches</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
