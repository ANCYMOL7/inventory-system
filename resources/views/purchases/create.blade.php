@extends('layouts.app')

@section('title', 'New Purchase')

@section('content')
<h1 class="mb-4">New Purchase</h1>

<form method="POST" action="{{ route('purchases.store') }}" id="purchaseForm">
    @csrf
    <div class="card mb-3">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Supplier Name *</label>
                    <input type="text" name="supplier_name" class="form-control @error('supplier_name') is-invalid @enderror" value="{{ old('supplier_name') }}" required>
                    @error('supplier_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Purchase Date *</label>
                    <input type="date" name="purchased_at" class="form-control" value="{{ old('purchased_at', date('Y-m-d')) }}" required>
                </div>
                <div class="col-12">
                    <label class="form-label">Notes</label>
                    <textarea name="notes" class="form-control" rows="1">{{ old('notes') }}</textarea>
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Items</span>
            <button type="button" class="btn btn-sm btn-success" id="addRow">+ Add Item</button>
        </div>
        <div class="card-body p-0">
            <table class="table mb-0" id="itemsTable">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Quantity</th>
                        <th>Unit Cost</th>
                        <th>Batch #</th>
                        <th>Expiry</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody id="itemsBody">
                    <tr class="item-row">
                        <td>
                            <select name="items[0][product_id]" class="form-select product-select" required>
                                <option value="">Select Product</option>
                                @foreach($products as $prod)
                                    <option value="{{ $prod->id }}" data-price="{{ $prod->sale_price }}">{{ $prod->name }} ({{ $prod->sku }})</option>
                                @endforeach
                            </select>
                        </td>
                        <td><input type="number" name="items[0][quantity]" class="form-control" min="1" value="1" required></td>
                        <td><input type="number" name="items[0][unit_cost]" class="form-control" step="0.01" min="0" value="0" required></td>
                        <td><input type="text" name="items[0][batch_number]" class="form-control" placeholder="Optional"></td>
                        <td><input type="date" name="items[0][expiry_date]" class="form-control"></td>
                        <td><button type="button" class="btn btn-sm btn-outline-danger remove-row">×</button></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <button type="submit" class="btn btn-primary">Record Purchase</button>
    <a href="{{ route('purchases.index') }}" class="btn btn-secondary">Cancel</a>
</form>

@push('scripts')
<script>
document.getElementById('addRow').onclick = function() {
    const tbody = document.getElementById('itemsBody');
    const rowCount = tbody.querySelectorAll('.item-row').length;
    const tr = document.createElement('tr');
    tr.className = 'item-row';
    tr.innerHTML = `
        <td>
            <select name="items[${rowCount}][product_id]" class="form-select" required>
                <option value="">Select Product</option>
                @foreach($products as $prod)
                    <option value="{{ $prod->id }}">{{ $prod->name }} ({{ $prod->sku }})</option>
                @endforeach
            </select>
        </td>
        <td><input type="number" name="items[${rowCount}][quantity]" class="form-control" min="1" value="1" required></td>
        <td><input type="number" name="items[${rowCount}][unit_cost]" class="form-control" step="0.01" min="0" value="0" required></td>
        <td><input type="text" name="items[${rowCount}][batch_number]" class="form-control"></td>
        <td><input type="date" name="items[${rowCount}][expiry_date]" class="form-control"></td>
        <td><button type="button" class="btn btn-sm btn-outline-danger remove-row">×</button></td>
    `;
    tbody.appendChild(tr);
};

document.getElementById('itemsBody').addEventListener('click', function(e) {
    if (e.target.classList.contains('remove-row')) {
        const rows = this.querySelectorAll('.item-row');
        if (rows.length > 1) e.target.closest('tr').remove();
        else alert('At least one item required');
    }
});
</script>
@endpush
@endsection
