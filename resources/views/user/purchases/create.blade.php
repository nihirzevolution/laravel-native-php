@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Add Purchase</h1>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('user.purchases.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Shop</label>
                <select name="shop_id" class="form-select" required>
                    <option value="">Select Shop</option>
                    @foreach ($shops as $shop)
                        <option value="{{ $shop->id }}">{{ $shop->shop_name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Product Name</label>
                <input type="text" name="product_name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Amount</label>
                <input type="number" name="amount" step="0.01" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-success">Add Purchase</button>
            <a href="{{ route('user.purchases.index') }}" class="btn btn-secondary">Back</a>
        </form>
    </div>
@endsection
