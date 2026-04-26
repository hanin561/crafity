<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\User;

class ShopController extends Controller
{
    public function index()
    {
        $products = Product::where('is_active', true)
            ->with('user')
            ->latest()
            ->get();
        return view('shop.index', compact('products'));
    }

    public function show($username)
    {
        $user = User::where('name', $username)->firstOrFail();
        $products = Product::where('user_id', $user->id)
            ->where('is_active', true)
            ->latest()
            ->get();
        return view('shop.show', compact('user', 'products'));
    }
}