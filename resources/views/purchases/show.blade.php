@extends('layouts.app')

@section('title', 'Purchase ' . $purchase->purchase_number)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Purchase {{ $purchase->purchase_number }}</h1>
    <a href="{{ route('purchases.index') }}" class="btn btn-secondary">Back</a>
</div>

<div class="card mb-3">
    <div class="card-body">
        <div class="row">
            <div class="col-md-6"><strong>Supplier:</strong> {{ $purchase->supplier_name }}</div>
            <div class="col-md-6"><strong>Date:</strong> {{ $purchase->purchased_at->format('M d, Y H:i') }}</div>
            <div class="col-12"><strong>Total:</strong> {{ number_format($purchase->total_amount, 2) }}</div>
            @if($purchase->notes)<div class="col-12 mt-2"><strong>Notes:</strong> {{ $purchase->notes }}</div>@endif
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">Items</div>
    <table class="table mb-0">
        <thead><tr><th>Product</th><th>Qty</th><th>Unit Cost</th><th>Batch</th><th>Expiry</th><th>Out of Stock?</th></tr></thead>
        <tbody>
            @foreach($purchase->items as $item)
                <tr>
                    <td>{{ $item->product->name }} ({{ $item->product->sku }})</td>
                    <td>{{ $item->quantity }}</td>
                    <td>{{ number_format($item->unit_cost, 2) }}</td>
                    <td>{{ $item->batch_number ?: '-' }}</td>
                    <td>{{ $item->expiry_date ? $item->expiry_date->format('Y-m-d') : '-' }}</td>
                    <td>
                        @if($item->was_out_of_stock)
                            <span class="badge bg-danger">Yes - {{ $item->quantity_when_out_of_stock }} purchased when OOS</span>
                        @else
                            -
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
