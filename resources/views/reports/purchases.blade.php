@extends('layouts.app')

@section('title', 'Purchases Report')

@section('content')
<h1 class="mb-4">Purchases Report</h1>

<form class="row g-2 mb-3" method="GET">
    <div class="col-auto"><input type="date" name="from" class="form-control" value="{{ $from }}"></div>
    <div class="col-auto"><input type="date" name="to" class="form-control" value="{{ $to }}"></div>
    <div class="col-auto"><button type="submit" class="btn btn-secondary">Filter</button></div>
</form>

<div class="mb-3"><div class="card"><div class="card-body"><strong>Total Purchases:</strong> {{ number_format($totalAmount, 2) }}</div></div></div>

<div class="card">
    <table class="table mb-0">
        <thead><tr><th>#</th><th>Date</th><th>Supplier</th><th>Amount</th><th></th></tr></thead>
        <tbody>
            @foreach($purchases as $p)
                <tr>
                    <td><a href="{{ route('purchases.show', $p) }}">{{ $p->purchase_number }}</a></td>
                    <td>{{ $p->purchased_at->format('M d, Y') }}</td>
                    <td>{{ $p->supplier_name }}</td>
                    <td>{{ number_format($p->total_amount, 2) }}</td>
                    <td><a href="{{ route('purchases.show', $p) }}" class="btn btn-sm btn-outline-primary">View</a></td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
