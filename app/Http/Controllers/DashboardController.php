<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\Shop;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalShops = Shop::count();

        $todayPurchases = Purchase::whereDate('purchase_date', today())->count();

        $todayTotal = Purchase::whereDate('purchase_date', today())->sum('total_amount');

        $monthTotal = Purchase::whereMonth('purchase_date', now()->month)
            ->sum('total_amount');

        return view('dashboard', compact(
            'totalShops',
            'todayPurchases',
            'todayTotal',
            'monthTotal'
        ));
    }
}
