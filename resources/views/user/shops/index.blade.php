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
                <select name="shop_ids[]" class="form-select" multiple required>
                    @foreach ($shops as $shop)
                        <option value="{{ $shop->id }}"
                            {{ auth()->user()->shops->contains($shop->id) ? 'selected' : '' }}>
                            {{ $shop->shop_name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-success">Save</button>
        </form>
    </div>
@endsection
