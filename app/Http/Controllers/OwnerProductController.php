<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OwnerProductController extends Controller
{
    public function index()
    {
        $owner = Auth::user();

        $shop = $owner->shop;

        if (!$shop) {
            return redirect()->route('owner.dashboard')
                ->with('error', 'You do not have a shop yet.');
        }

        $products = $shop->products()->get();

        return view('owner.products.index', compact('shop', 'products'));
    }
    // public function index()
    // {
    //     $shop = Auth::user()->shop; // assuming one shop per owner
    //     $products = $shop->products()->latest()->get();

    //     return view('owner.products.index', compact('products'));
    // }

    // Show create product form
    public function create()
    {
        return view('owner.products.create');
    }

    // Store new product
    public function store(Request $request)
    {
        $request->validate([
            'product_name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
        ]);

        $shop = Auth::user()->shop;

        $shop->products()->create([
            'product_name' => $request->product_name,
            'price' => $request->price,
        ]);

        return redirect()->route('owner.products.index')->with('success', 'Product added successfully.');
    }
}
