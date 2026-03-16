<?php

namespace App\Http\Controllers;

use App\Models\Shop;
use Illuminate\Http\Request;

class UserShopController extends Controller
{
    public function index()
    {
        $shops = Shop::all(); // all shops
        $user = auth()->user();

        // Get the IDs of shops the user already follows
        $selectedShops = $user->shops ? $user->shops->pluck('id') : collect();

        return view('user.shops.index', compact('shops', 'selectedShops'));
    }

    public function store(Request $request)
    {
        // Accept empty selection
        $request->validate([
            'shop_ids' => 'nullable|array'
        ]);

        // Sync user shops (add/remove as necessary)
        auth()->user()->shops()->sync($request->shop_ids ?? []);

        return redirect()->back()->with('success', 'Your shops have been updated!');
    }
}
