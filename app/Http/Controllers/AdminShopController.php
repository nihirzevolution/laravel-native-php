<?php

namespace App\Http\Controllers;

use App\Models\Shop;
use App\Models\User;
use Illuminate\Http\Request;

class AdminShopController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $shops = Shop::with('owner')->get();

        return view('admin.shops.index', compact('shops'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $owners = User::where('role', 'owner')->get();

        return view('admin.shops.create', compact('owners'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'shop_name' => 'required',
            'owner_id' => 'required|exists:users,id',
        ]);

        Shop::create([
            'shop_name' => $request->shop_name,
            'owner_id' => $request->owner_id,
            'location' => $request->location,
        ]);

        return redirect()->route('admin.shops.index')->with('success', 'Shop created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $owners = User::where('role', 'owner')->get();
        return view('admin.shops.edit', compact('shop', 'owners'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Shop $shop)
    {
        $owners = User::where('role', 'owner')->get();
        return view('admin.shops.edit', compact('shop', 'owners'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Shop $shop)
    {
        $request->validate([
            'shop_name' => 'required',
            'owner_id' => 'required|exists:users,id',
        ]);

        $shop->update($request->all());
        return redirect()->route('admin.shops.index')->with('success', 'Shop updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Shop $shop)
    {
        $shop->delete();
        return back()->with('success', 'Shop deleted successfully.');
    }
}
