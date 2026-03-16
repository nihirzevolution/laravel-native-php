@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Your Purchases</h1>

        @if ($purchases->isEmpty())
            <p>You haven't made any purchases yet.</p>
        @else
            <ul class="list-group">
                @foreach ($purchases as $purchase)
                    <li class="list-group-item">
                        {{ $purchase->product_name ?? 'Unnamed Product' }} -
                        {{ $purchase->created_at->format('M d, Y') }}
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
@endsection
