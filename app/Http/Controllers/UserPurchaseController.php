<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Purchase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserPurchaseController extends Controller
{
    public function index()
    {
        $purchases = auth()->user()->purchases()->with('shop')->latest()->get();

        return view('user.purchases.index', compact('purchases'));
    }

    // Show form to create purchase for shops user follows
    public function create()
    {
        $shops = auth()->user()->shops;
        return view('user.purchases.create', compact('shops'));
    }

    // Store purchase
    public function store(Request $request)
    {
        $request->validate([
            'shop_id' => 'required|exists:shops,id',
            'product_name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
        ]);

        auth()->user()->purchases()->create([
            'shop_id' => $request->shop_id,
            'product_name' => $request->product_name,
            'amount' => $request->amount,
        ]);

        return redirect()->route('user.purchases.index')->with('success', 'Purchase added successfully!');
    }
}
