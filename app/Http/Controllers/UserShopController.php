<?php

namespace App\Http\Controllers;

use App\Models\Shop;
use Illuminate\Http\Request;

class UserShopController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $shops = Shop::all();
        return view('user.shops.index', compact('shops', 'user'));
    }

    public function store(Request $request)
    {
        $request->validate(['shop_ids' => 'required|array']);
        auth()->user()->shops()->sync($request->shop_ids);
        return redirect()->back()->with('success', 'Your shops updated!');
    }
}
