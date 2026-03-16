@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Purchases</h1>

        @if ($purchases->count())
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Product</th>
                        <th>Quantity</th>
                        <th>Total Price</th>
                        <th>Purchased By</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($purchases as $purchase)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $purchase->product->product_name ?? 'N/A' }}</td>
                            <td>{{ $purchase->quantity }}</td>
                            <td>{{ $purchase->quantity * $purchase->price }}</td>
                            <td>{{ $purchase->user->name ?? 'N/A' }}</td>
                            <td>{{ $purchase->created_at->format('d-m-Y H:i') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p>No purchases found.</p>
        @endif
    </div>
@endsection
