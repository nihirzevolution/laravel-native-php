@extends('layouts.app')

@section('content')
    <div class="container">

        <div class="card">
            <div class="card-header">
                <h4>Add Purchase</h4>
            </div>

            <div class="card-body">

                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('purchases.store') }}" method="POST">
                    @csrf

                    <div class="row">

                        <!-- Shop -->

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Select Shop</label>

                            <select name="shop_id" class="form-control" required>
                                <option value="">Choose Shop</option>

                                @foreach ($shops as $shop)
                                    <option value="{{ $shop->id }}">
                                        {{ $shop->shop_name }}
                                    </option>
                                @endforeach

                            </select>
                        </div>

                        <!-- Product -->

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Select Product</label>

                            <select name="product_id" id="product" class="form-control" required>

                                <option value="">Choose Product</option>

                                @foreach ($products as $product)
                                    <option value="{{ $product->id }}" data-price="{{ $product->price }}">

                                        {{ $product->product_name }} (₹{{ $product->price }})

                                    </option>
                                @endforeach

                            </select>
                        </div>

                        <!-- Quantity -->

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Quantity</label>

                            <input type="number" name="quantity" id="quantity" class="form-control" value="1"
                                min="1" required>

                        </div>

                        <!-- Price (Auto Filled) -->

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Price</label>

                            <input type="text" name="price_at_purchase" id="price" class="form-control" readonly>

                        </div>

                        <!-- Total -->

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Total</label>

                            <input type="text" id="total" class="form-control" readonly>

                        </div>

                        <!-- Date -->

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Purchase Date</label>

                            <input type="date" name="purchase_date" class="form-control" value="{{ date('Y-m-d') }}"
                                required>

                        </div>

                        <!-- Notes -->

                        <div class="col-md-12 mb-3">
                            <label class="form-label">Notes</label>

                            <textarea name="notes" class="form-control" rows="3"></textarea>

                        </div>

                    </div>

                    <button class="btn btn-primary">
                        Save Purchase
                    </button>

                    <a href="{{ route('purchases.index') }}" class="btn btn-secondary">
                        Back </a>

                </form>

            </div>
        </div>

    </div>

    <script>
        let productSelect = document.getElementById('product');
        let quantityInput = document.getElementById('quantity');

        productSelect.addEventListener('change', updatePrice);
        quantityInput.addEventListener('input', updateTotal);

        function updatePrice() {

            let selected = productSelect.options[productSelect.selectedIndex];

            let price = selected.getAttribute('data-price');

            document.getElementById('price').value = price;

            updateTotal();
        }

        function updateTotal() {

            let price = document.getElementById('price').value;
            let qty = document.getElementById('quantity').value;

            let total = price * qty;

            document.getElementById('total').value = total.toFixed(2);
        }
    </script>
@endsection
