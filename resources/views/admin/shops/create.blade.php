@extends('layouts.app')

@section('content')
    <div class="container">
        <h1 class="mb-4">Add New Shop</h1>

        <!-- Validation Errors -->
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Create Shop Form -->
        <div class="card">
            <div class="card-body">
                <form action="{{ route('admin.shops.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="shop_name" class="form-label">Shop Name</label>
                        <input type="text" name="shop_name" id="shop_name" class="form-control" required
                            value="{{ old('shop_name') }}">
                    </div>

                    <div class="mb-3">
                        <label for="owner_id" class="form-label">Shop Owner</label>
                        <select name="owner_id" id="owner_id" class="form-select" required>
                            <option value="">Select Owner</option>
                            @foreach ($owners as $owner)
                                <option value="{{ $owner->id }}" {{ old('owner_id') == $owner->id ? 'selected' : '' }}>
                                    {{ $owner->name }} ({{ $owner->email }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="location" class="form-label">Location</label>
                        <input type="text" name="location" id="location" class="form-control"
                            value="{{ old('location') }}">
                    </div>

                    <button type="submit" class="btn btn-success">Create Shop</button>
                    <a href="{{ route('admin.shops.index') }}" class="btn btn-secondary">Back</a>
                </form>
            </div>
        </div>
    </div>
@endsection
