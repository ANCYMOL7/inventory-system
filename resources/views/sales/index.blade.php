@extends('layouts.app')

@section('title', 'Sales')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Sales</h1>
    <a href="{{ route('sales.create') }}" class="btn btn-primary">New Sale</a>
</div>

<div class="card">
    <table class="table table-hover mb-0">
        <thead>
            <tr>
                <th>#</th>
                <th>Customer</th>
                <th>Date</th>
                <th>Items</th>
                <th>Total</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse($sales as $s)
                <tr>
                    <td><a href="{{ route('sales.show', $s) }}">{{ $s->sale_number }}</a></td>
                    <td>{{ $s->customer_name ?: '-' }}</td>
                    <td>{{ $s->sold_at->format('M d, Y') }}</td>
                    <td>{{ $s->items->sum('quantity') }} items</td>
                    <td>{{ number_format($s->total_amount, 2) }}</td>
                    <td><a href="{{ route('sales.show', $s) }}" class="btn btn-sm btn-outline-primary">View</a></td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center py-4">No sales yet. <a href="{{ route('sales.create') }}">Record one</a></td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-2">{{ $sales->links() }}</div>
@endsection
