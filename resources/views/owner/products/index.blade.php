@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Products</h1>

        <a href="{{ route('owner.products.create') }}" class="btn btn-primary mb-3">Add New Product</a>

        @if ($products->count())
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($products as $product)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $product->product_name }}</td>
                            <td>{{ $product->price }}</td>
                            <td>
                                <!-- Add edit/delete buttons if needed -->
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p>No products found.</p>
        @endif
    </div>
@endsection
