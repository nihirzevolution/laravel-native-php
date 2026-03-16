@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Add New Product</h1>

        <form action="{{ route('owner.products.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="product_name" class="form-label">Product Name</label>
                <input type="text" class="form-control" name="product_name" id="product_name" required>
            </div>

            <div class="mb-3">
                <label for="price" class="form-label">Price</label>
                <input type="number" class="form-control" name="price" id="price" required>
            </div>

            <button type="submit" class="btn btn-success">Save</button>
            <a href="{{ route('owner.products.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
@endsection
