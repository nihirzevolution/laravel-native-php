<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\Shop;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OwnerShopController extends Controller
{
    public function dashboard()
    {
        $ownerId = Auth::id();

        // Total shops owned by this owner
        $totalShops = Shop::where('owner_id', $ownerId)->count();

        // Total purchases in the owner's shops
        $totalPurchases = Purchase::whereIn('shop_id', function ($q) use ($ownerId) {
            $q->select('id')
                ->from('shops')
                ->where('owner_id', $ownerId);
        })->count();

        return view('owner.dashboard', compact('totalShops', 'totalPurchases'));
    }

    public function users()
    {
        $shop = auth()->user()->shop; // assuming one shop per owner
        $users = $shop->users; // users assigned to this shop
        return view('owner.users.index', compact('shop', 'users'));
    }

    // Show form to add users to shop
    public function addUsersForm()
    {
        $shop = auth()->user()->shop;
        $allUsers = User::where('role', 'user')->get(); // all users
        return view('owner.users.add', compact('shop', 'allUsers'));
    }

    // Store selected users
    public function storeUsers(Request $request)
    {
        $shop = auth()->user()->shop;

        $request->validate([
            'user_ids' => 'required|array',
        ]);

        $shop->users()->sync($request->user_ids); // sync will replace existing
        return redirect()->route('owner.users.index')->with('success', 'Users updated for your shop.');
    }
}
