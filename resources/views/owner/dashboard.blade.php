@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Owner Dashboard</h1>

        <div class="row mt-4">
            <div class="col-md-4">
                <div class="card text-white bg-primary mb-3">
                    <div class="card-header">Total Shops</div>
                    <div class="card-body">
                        <h5 class="card-title">{{ $totalShops }}</h5>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card text-white bg-success mb-3">
                    <div class="card-header">Total Purchases</div>
                    <div class="card-body">
                        <h5 class="card-title">{{ $totalPurchases }}</h5>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
