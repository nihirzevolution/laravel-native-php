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

            <!-- Shop selection -->
            <div class="mb-3">
                <label class="form-label">Shop</label>
                <select name="shop_id" id="shop_id" class="form-select" required>
                    <option value="">Select Shop</option>
                    @foreach ($shops as $shop)
                        <option value="{{ $shop->id }}">{{ $shop->shop_name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Product selection -->
            <div class="mb-3">
                <label class="form-label">Product</label>
                <select name="product_id" id="product_id" class="form-select" required>
                    <option value="">Select Product</option>
                    <!-- Products loaded dynamically -->
                </select>
            </div>

            <!-- Product price (readonly) -->
            <div class="mb-3">
                <label class="form-label">Price (per unit)</label>
                <input type="text" id="product_price" class="form-control" readonly>
            </div>

            <!-- Quantity input -->
            <div class="mb-3">
                <label class="form-label">Quantity</label>
                <input type="number" name="quantity" id="quantity" min="1" class="form-control" required>
            </div>

            <!-- Total amount (readonly) -->
            <div class="mb-3">
                <label class="form-label">Total Amount</label>
                <input type="text" id="total_amount" class="form-control" readonly>
            </div>

            <button type="submit" class="btn btn-success">Add Purchase</button>
            <a href="{{ route('user.purchases.index') }}" class="btn btn-secondary">Back</a>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const shopSelect = document.getElementById('shop_id');
            const productSelect = document.getElementById('product_id');
            const productPriceInput = document.getElementById('product_price');
            const quantityInput = document.getElementById('quantity');
            const totalInput = document.getElementById('total_amount');

            let productPrice = 0;

            // Load products for selected shop
            shopSelect.addEventListener('change', function() {
                const shopId = this.value;
                productSelect.innerHTML = '<option value="">Loading...</option>';
                productPriceInput.value = '';
                totalInput.value = '';

                if (shopId) {
                    fetch(`/shops/${shopId}/products`)
                        .then(response => response.json())
                        .then(data => {
                            let options = '<option value="">Select Product</option>';
                            data.forEach(product => {
                                const price = parseFloat(product.price) || 0;
                                options +=
                                    `<option value="${product.id}" data-price="${price}">${product.product_name}</option>`;
                            });
                            productSelect.innerHTML = options;
                        });
                } else {
                    productSelect.innerHTML = '<option value="">Select Product</option>';
                }
            });

            // When product changes, set price and recalc total
            productSelect.addEventListener('change', function() {
                const selectedOption = this.selectedOptions[0];
                productPrice = selectedOption ? parseFloat(selectedOption.dataset.price) || 0 : 0;
                productPriceInput.value = productPrice.toFixed(2);
                updateTotal();
            });

            // When quantity changes, update total
            quantityInput.addEventListener('input', updateTotal);

            function updateTotal() {
                const quantity = parseFloat(quantityInput.value) || 0;
                if (productPrice > 0 && quantity > 0) {
                    const total = productPrice * quantity;
                    totalInput.value = total.toFixed(2);
                } else {
                    totalInput.value = '';
                }
            }
        });
    </script>
@endpush
