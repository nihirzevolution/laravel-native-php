@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>My Purchases</h1>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if ($purchases->isEmpty())
            <p>You have not added any purchases yet.</p>
            <a href="{{ route('user.purchases.create') }}" class="btn btn-primary">Add Purchase</a>
        @else
            <table class="table table-striped mt-3">
                <thead>
                    <tr>
                        <th>Shop</th>
                        <th>Product Name</th>
                        <th>Amount</th>
                        <th>Purchased At</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($purchases as $purchase)
                        <tr>
                            <td>{{ $purchase->shop->shop_name }}</td>
                            <td>{{ $purchase->product_name }}</td>
                            <td>${{ number_format($purchase->amount, 2) }}</td>
                            <td>{{ $purchase->created_at->format('Y-m-d H:i') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <a href="{{ route('user.purchases.create') }}" class="btn btn-primary mt-2">Add New Purchase</a>
        @endif
    </div>
@endsection
