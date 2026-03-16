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
        $user = auth()->user();
        $purchases = $user->purchases()->with(['shop', 'product'])->orderBy('created_at', 'desc')->get();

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
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string',
        ]);

        $product = Product::findOrFail($request->product_id);

        $purchase = auth()->user()->purchases()->create([
            'shop_id' => $request->shop_id,
            'product_id' => $request->product_id,
            'quantity' => $request->quantity,
            'price_at_purchase' => $product->price,
            'total_amount' => $product->price * $request->quantity,
            'purchase_date' => $request->purchase_date ?? now(),
            'notes' => $request->notes,
        ]);

        return redirect()->route('user.purchases.index')->with('success', 'Purchase added successfully!');
    }
}
