@extends('layouts.app')

@section('content')
    <div class="row">
        <div class="col-md-6 offset-md-3">
            <h1>Add New Shop</h1>

            <form action="/products" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="shop_id" class="form-label">Shop Name</label>
                    <select name="shop_id" id="shop_id" class="form-select">
                        @foreach ($shops as $shop)
                            <option value="{{ $shop->id }}">{{ $shop->shop_name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="product_name" class="form-label">Product Name</label>
                    <input type="text" class="form-control" id="product_name" name="product_name" required>
                </div>

                <div class="mb-3">
                    <label for="price" class="form-label">Price</label>
                    <input type="text" class="form-control" id="price" name="price" required>
                </div>

                <button type="submit" class="btn btn-primary">Create Shop</button>
            </form>

        </div>
    </div>
@endsection
