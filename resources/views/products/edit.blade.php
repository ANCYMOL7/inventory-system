@extends('layouts.app')

@section('title', 'Edit Product')

@section('content')
<h1 class="mb-4">Edit Product</h1>

<form method="POST" action="{{ route('products.update', $product) }}">
    @csrf @method('PUT')
    <div class="card mb-3">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Name *</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $product->name) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">SKU *</label>
                    <input type="text" name="sku" class="form-control" value="{{ old('sku', $product->sku) }}" required>
                </div>
                <div class="col-12">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="2">{{ old('description', $product->description) }}</textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Category</label>
                    <input type="text" name="category" class="form-control" value="{{ old('category', $product->category) }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Unit *</label>
                    <input type="text" name="unit" class="form-control" value="{{ old('unit', $product->unit) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Sale Price *</label>
                    <input type="number" name="sale_price" step="0.01" class="form-control" value="{{ old('sale_price', $product->sale_price) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Low Stock Alert *</label>
                    <input type="number" name="low_stock_alert" class="form-control" value="{{ old('low_stock_alert', $product->low_stock_alert) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Costing Method *</label>
                    <select name="costing_method" class="form-select">
                        <option value="FIFO" {{ $product->costing_method == 'FIFO' ? 'selected' : '' }}>FIFO</option>
                        <option value="LIFO" {{ $product->costing_method == 'LIFO' ? 'selected' : '' }}>LIFO</option>
                    </select>
                </div>
            </div>
        </div>
    </div>
    <button type="submit" class="btn btn-primary">Update Product</button>
    <a href="{{ route('products.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
