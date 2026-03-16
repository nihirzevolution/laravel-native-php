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
        $user = Auth::user();
        $purchases = $user->purchases()->with('product', 'shop')->latest()->get();

        return view('user.purchases.index', compact('purchases'));
    }

    // Show form to create purchase for shops user follows
    public function create()
    {
        $user = Auth::user();
        $shops = $user->shops()->with('products')->get();

        return view('user.purchases.create', compact('shops'));
    }

    // Store purchase
    public function store(Request $request)
    {
        $request->validate([
            'shop_id' => 'required|exists:shops,id',
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($request->product_id);
        $total = $product->price * $request->quantity;

        Purchase::create([
            'shop_id' => $request->shop_id,
            'product_id' => $product->id,
            'user_id' => Auth::id(),
            'quantity' => $request->quantity,
            'price_at_purchase' => $product->price,
            'total_amount' => $total,
            'purchase_date' => now(),
        ]);

        return redirect()->route('user.purchases.index')->with('success', 'Purchase added successfully.');
    }
}
