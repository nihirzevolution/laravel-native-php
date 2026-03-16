@extends('layouts.app')

@section('content')
    <div class="container">
        <h1 class="mb-4">Admin Dashboard</h1>

        <div class="row g-3">
            <!-- Total Users -->
            <div class="col-md-3">
                <div class="card text-white bg-primary h-100">
                    <div class="card-body">
                        <h5 class="card-title">Total Users</h5>
                        <h2 class="card-text">{{ $totalUsers }}</h2>
                    </div>
                </div>
            </div>

            <!-- Total Owners -->
            <div class="col-md-3">
                <div class="card text-white bg-success h-100">
                    <div class="card-body">
                        <h5 class="card-title">Total Shop Owners</h5>
                        <h2 class="card-text">{{ $totalOwners }}</h2>
                    </div>
                </div>
            </div>

            <!-- Total Shops -->
            <div class="col-md-3">
                <div class="card text-white bg-warning h-100">
                    <div class="card-body">
                        <h5 class="card-title">Total Shops</h5>
                        <h2 class="card-text">{{ $totalShops }}</h2>
                    </div>
                </div>
            </div>

            <!-- Total Purchases -->
            <div class="col-md-3">
                <div class="card text-white bg-danger h-100">
                    <div class="card-body">
                        <h5 class="card-title">Total Purchases</h5>
                        <h2 class="card-text">{{ $totalPurchases }}</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
