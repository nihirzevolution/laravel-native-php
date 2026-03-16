@extends('layouts.app')

@section('content')
    <div class="row">

        <div class="col-md-3">
            <div class="card p-3">
                <h5>Total Shops</h5>
                <h2>{{ $totalShops }}</h2>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-3">
                <h5>Today's Purchases</h5>
                <h2>{{ $todayPurchases }}</h2>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-3">
                <h5>Today's Spending</h5>
                <h2>₹{{ $todayTotal }}</h2>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-3">
                <h5>This Month</h5>
                <h2>₹{{ $monthTotal }}</h2>
            </div>
        </div>

    </div>
@endsection
