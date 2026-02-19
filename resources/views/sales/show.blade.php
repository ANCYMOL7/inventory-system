@extends('layouts.app')

@section('title', 'Sale ' . $sale->sale_number)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Sale {{ $sale->sale_number }}</h1>
    <a href="{{ route('sales.index') }}" class="btn btn-secondary">Back</a>
</div>

<div class="card mb-3">
    <div class="card-body">
        <div class="row">
            <div class="col-md-6"><strong>Customer:</strong> {{ $sale->customer_name ?: '-' }}</div>
            <div class="col-md-6"><strong>Date:</strong> {{ $sale->sold_at->format('M d, Y H:i') }}</div>
            <div class="col-md-6"><strong>Total Amount:</strong> {{ number_format($sale->total_amount, 2) }}</div>
            <div class="col-md-6"><strong>Total Cost:</strong> {{ number_format($sale->total_cost, 2) }}</div>
            <div class="col-md-6"><strong>Profit:</strong> {{ number_format($sale->total_amount - $sale->total_cost, 2) }}</div>
            @if($sale->notes)<div class="col-12 mt-2"><strong>Notes:</strong> {{ $sale->notes }}</div>@endif
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">Items</div>
    <table class="table mb-0">
        <thead><tr><th>Product</th><th>Qty</th><th>Unit Price</th><th>Subtotal</th></tr></thead>
        <tbody>
            @foreach($sale->items as $item)
                <tr>
                    <td>{{ $item->product->name }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>{{ number_format($item->unit_price, 2) }}</td>
                    <td>{{ number_format($item->quantity * $item->unit_price, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
