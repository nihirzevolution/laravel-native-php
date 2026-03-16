@extends('layouts.app')

@section('content')
    <div class="row">
        <div class="col-md-12">
            <h1>Products</h1>
            <a href="{{ route('purchases.create') }}" class="btn btn-primary mb-3">Add Purchase</a>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Price</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($purchases as $purchase)
                        <tr>
                            <td>{{ $purchase->product_name }}</td>
                            <td>{{ $purchase->shop->shop_name }}</td>
                            <td>{{ number_format($purchase->price, 2) }}</td>
                            <td>
                                {{-- <a href="{{ route('purchases.edit', $purchase->id) }}" class="btn btn-sm btn-warning">Edit</a> --}}
                                {{-- <form action="{{ route('purchases.destroy', $purchase->id) }}" method="POST"
                                    style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger"
                                        onclick="return confirm('Are you sure you want to delete this product?')">Delete</button>
                                </form> --}}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
