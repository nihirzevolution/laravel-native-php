<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\Shop;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalUsers = User::where('role', 'user')->count();
        $totalOwners = User::where('role', 'owner')->count();
        $totalShops = Shop::count();
        $totalPurchases = Purchase::count();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalOwners',
            'totalShops',
            'totalPurchases'
        ));
    }
}
