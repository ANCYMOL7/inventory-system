@extends('layouts.app')

@section('title', 'Sales Report')

@section('content')
<h1 class="mb-4">Sales Report</h1>

<form class="row g-2 mb-3" method="GET">
    <div class="col-auto"><input type="date" name="from" class="form-control" value="{{ $from }}"></div>
    <div class="col-auto"><input type="date" name="to" class="form-control" value="{{ $to }}"></div>
    <div class="col-auto"><button type="submit" class="btn btn-secondary">Filter</button></div>
</form>

<div class="row mb-3">
    <div class="col-md-4"><div class="card"><div class="card-body"><strong>Revenue:</strong> {{ number_format($totalRevenue, 2) }}</div></div></div>
    <div class="col-md-4"><div class="card"><div class="card-body"><strong>Cost:</strong> {{ number_format($totalCost, 2) }}</div></div></div>
    <div class="col-md-4"><div class="card"><div class="card-body"><strong>Profit:</strong> {{ number_format($profit, 2) }}</div></div></div>
</div>

<div class="card">
    <table class="table mb-0">
        <thead><tr><th>#</th><th>Date</th><th>Customer</th><th>Amount</th><th></th></tr></thead>
        <tbody>
            @foreach($sales as $s)
                <tr>
                    <td><a href="{{ route('sales.show', $s) }}">{{ $s->sale_number }}</a></td>
                    <td>{{ $s->sold_at->format('M d, Y') }}</td>
                    <td>{{ $s->customer_name ?: '-' }}</td>
                    <td>{{ number_format($s->total_amount, 2) }}</td>
                    <td><a href="{{ route('sales.show', $s) }}" class="btn btn-sm btn-outline-primary">View</a></td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
