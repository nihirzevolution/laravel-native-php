@extends('layouts.app')
@section('content')
    <div class="container">
        <h1 class="mb-4">Users for {{ $shop->shop_name }}</h1>

        <a href="{{ route('owner.users.add') }}" class="btn btn-primary mb-3">Add/Remove Users</a>

        <ul class="list-group">
            @forelse($users as $user)
                <li class="list-group-item">{{ $user->name }} ({{ $user->email }})</li>
            @empty
                <li class="list-group-item">No users assigned yet.</li>
            @endforelse
        </ul>
    </div>
@endsection
