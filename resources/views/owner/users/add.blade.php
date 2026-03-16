@extends('layouts.app')
@section('content')
    <div class="container">
        <h1 class="mb-4">Assign Users to {{ $shop->shop_name }}</h1>

        <form action="{{ route('owner.users.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Select Users</label>
                <select name="user_ids[]" class="form-select" multiple required>
                    @foreach ($allUsers as $user)
                        <option value="{{ $user->id }}" {{ $shop->users->contains($user->id) ? 'selected' : '' }}>
                            {{ $user->name }} ({{ $user->email }})
                        </option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-success">Save</button>
            <a href="{{ route('owner.users.index') }}" class="btn btn-secondary">Back</a>
        </form>
    </div>
@endsection
