@extends('layouts.app')

@section('title', 'Inventory Report')

@section('content')
<h1 class="mb-4">Inventory Report</h1>

<form class="mb-3" method="GET">
    <div class="form-check">
        <input type="checkbox" name="low_stock" value="1" class="form-check-input" {{ request('low_stock') ? 'checked' : '' }}>
        <label class="form-check-label">Low stock only</label>
    </div>
    <button type="submit" class="btn btn-secondary btn-sm mt-2">Filter</button>
</form>

<div class="card">
    <table class="table mb-0">
        <thead>
            <tr>
                <th>Product</th>
                <th>SKU</th>
                <th>Stock</th>
                <th>Unit</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $p)
                <tr class="{{ $p->isOutOfStock() ? 'table-danger' : ($p->isLowStock() ? 'table-warning' : '') }}">
                    <td><a href="{{ route('products.show', $p) }}">{{ $p->name }}</a></td>
                    <td>{{ $p->sku }}</td>
                    <td>{{ $p->current_stock }}</td>
                    <td>{{ $p->unit }}</td>
                    <td>
                        @if($p->isOutOfStock()) <span class="badge bg-danger">Out</span>
                        @elseif($p->isLowStock()) <span class="badge bg-warning">Low</span>
                        @else <span class="badge bg-success">OK</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
