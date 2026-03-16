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

        <!-- Optional: Quick Links -->
        <div class="mt-5">
            <h4>Quick Actions</h4>
            <div class="d-flex gap-3 flex-wrap">
                <a href="{{ route('admin.shops.index') }}" class="btn btn-primary">Manage Shops</a>
                <a href="{{ route('admin.owners.index') }}" class="btn btn-success">Manage Owners</a>
                <a href="{{ route('admin.users.index') }}" class="btn btn-info">Manage Users</a>
            </div>
        </div>
    </div>
@endsection
