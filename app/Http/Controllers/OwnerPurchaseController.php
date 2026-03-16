<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Purchase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OwnerPurchaseController extends Controller
{
    public function index()
    {
        $shop = Auth::user()->shop;
        $purchases = $shop->purchases()->with('product', 'user')->latest()->get();

        return view('owner.purchases.index', compact('purchases'));
    }

    // Show form to create purchase for assigned users
    public function create()
    {
        $shop = Auth::user()->shop;
        $products = $shop->products;
        $users = $shop->users; // only assigned users

        return view('owner.purchases.create', compact('products', 'users'));
    }

    // Store purchase
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($request->product_id);
        $total = $product->price * $request->quantity;

        Purchase::create([
            'shop_id' => Auth::user()->shop->id,
            'product_id' => $product->id,
            'user_id' => $request->user_id,
            'quantity' => $request->quantity,
            'price_at_purchase' => $product->price,
            'total_amount' => $total,
            'purchase_date' => now(),
        ]);

        return redirect()->route('owner.purchases.index')->with('success', 'Purchase added successfully.');
    }
}
