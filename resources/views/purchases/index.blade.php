@extends('layouts.app')

@section('title', 'Purchases')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Purchases</h1>
    <a href="{{ route('purchases.create') }}" class="btn btn-primary">New Purchase</a>
</div>

<div class="card">
    <table class="table table-hover mb-0">
        <thead>
            <tr>
                <th>#</th>
                <th>Supplier</th>
                <th>Date</th>
                <th>Items</th>
                <th>Total</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse($purchases as $p)
                <tr>
                    <td><a href="{{ route('purchases.show', $p) }}">{{ $p->purchase_number }}</a></td>
                    <td>{{ $p->supplier_name }}</td>
                    <td>{{ $p->purchased_at->format('M d, Y') }}</td>
                    <td>{{ $p->items->sum('quantity') }} items</td>
                    <td>{{ number_format($p->total_amount, 2) }}</td>
                    <td><a href="{{ route('purchases.show', $p) }}" class="btn btn-sm btn-outline-primary">View</a></td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center py-4">No purchases yet. <a href="{{ route('purchases.create') }}">Record one</a></td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-2">{{ $purchases->links() }}</div>
@endsection
