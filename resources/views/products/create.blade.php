@extends('layouts.app')

@section('title', 'Add Product')

@section('content')
<h1 class="mb-4">Add Product</h1>

<form method="POST" action="{{ route('products.store') }}">
    @csrf
    <div class="card mb-3">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Name *</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">SKU *</label>
                    <input type="text" name="sku" class="form-control @error('sku') is-invalid @enderror" value="{{ old('sku') }}" required>
                    @error('sku')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="2">{{ old('description') }}</textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Category</label>
                    <input type="text" name="category" class="form-control" value="{{ old('category') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Unit *</label>
                    <input type="text" name="unit" class="form-control" value="{{ old('unit', 'pcs') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Sale Price *</label>
                    <input type="number" name="sale_price" step="0.01" class="form-control @error('sale_price') is-invalid @enderror" value="{{ old('sale_price', 0) }}" required>
                    @error('sale_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Low Stock Alert *</label>
                    <input type="number" name="low_stock_alert" class="form-control" value="{{ old('low_stock_alert', 10) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Costing Method *</label>
                    <select name="costing_method" class="form-select">
                        <option value="FIFO" {{ old('costing_method', 'FIFO') == 'FIFO' ? 'selected' : '' }}>FIFO</option>
                        <option value="LIFO" {{ old('costing_method') == 'LIFO' ? 'selected' : '' }}>LIFO</option>
                    </select>
                </div>
            </div>
        </div>
    </div>
    <button type="submit" class="btn btn-primary">Create Product</button>
    <a href="{{ route('products.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
