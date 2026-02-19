@extends('layouts.app')

@section('title', 'Products')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Products</h1>
    <a href="{{ route('products.create') }}" class="btn btn-primary">Add Product</a>
</div>

<form class="mb-3 row g-2" method="GET">
    <div class="col-auto"><input type="text" name="search" class="form-control" placeholder="Search..." value="{{ request('search') }}"></div>
    <div class="col-auto">
        <div class="form-check">
            <input type="checkbox" name="low_stock" value="1" class="form-check-input" {{ request('low_stock') ? 'checked' : '' }}>
            <label class="form-check-label">Low stock only</label>
        </div>
    </div>
    <div class="col-auto"><button type="submit" class="btn btn-secondary">Filter</button></div>
</form>

<div class="card">
    <table class="table table-hover mb-0">
        <thead>
            <tr>
                <th>SKU</th>
                <th>Name</th>
                <th>Category</th>
                <th>Stock</th>
                <th>Price</th>
                <th>Costing</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $p)
                <tr class="{{ $p->isOutOfStock() ? 'table-danger' : ($p->isLowStock() ? 'table-warning' : '') }}">
                    <td>{{ $p->sku }}</td>
                    <td><a href="{{ route('products.show', $p) }}">{{ $p->name }}</a></td>
                    <td>{{ $p->category ?: '-' }}</td>
                    <td>
                        {{ $p->current_stock }} {{ $p->unit }}
                        @if($p->isOutOfStock()) <span class="badge bg-danger">Out of stock</span>
                        @elseif($p->isLowStock()) <span class="badge bg-warning">Low</span>
                        @endif
                    </td>
                    <td>{{ number_format($p->sale_price, 2) }}</td>
                    <td>{{ $p->costing_method }}</td>
                    <td class="text-end">
                        <a href="{{ route('products.edit', $p) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                        <form action="{{ route('products.destroy', $p) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this product?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center py-4">No products found. <a href="{{ route('products.create') }}">Add one</a></td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-2">{{ $products->withQueryString()->links() }}</div>
@endsection
