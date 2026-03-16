@extends('layouts.app')

@section('content')
    <div class="container">
        <h1 class="mb-4">Select Shops You Want to Follow</h1>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form action="{{ route('user.shops.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Shops</label>
                <div>
                    @foreach ($shops as $shop)
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="shop_ids[]" value="{{ $shop->id }}"
                                id="shop-{{ $shop->id }}" {{ $selectedShops->contains($shop->id) ? 'checked' : '' }}>
                            <label class="form-check-label" for="shop-{{ $shop->id }}">
                                {{ $shop->shop_name }}
                            </label>
                        </div>
                    @endforeach
                </div>
            </div>

            <button type="submit" class="btn btn-success">Save</button>
        </form>
    </div>
@endsection
