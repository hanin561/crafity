<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;

class OrderController extends Controller
{
    public function create(Product $product)
    {
        return view('orders.create', compact('product'));
    }

    public function store(Request $request, Product $product)
    {
        $request->validate([
            'buyer_name' => 'required|string|max:255',
            'buyer_email' => 'required|email',
            'buyer_phone' => 'nullable|string|max:20',
            'buyer_address' => 'nullable|string',
        ]);

        Order::create([
            'product_id' => $product->id,
            'buyer_id' => auth()->id(),
            'seller_id' => $product->user_id,
            'price' => $product->price,
            'status' => 'pending',
            'buyer_name' => $request->buyer_name,
            'buyer_email' => $request->buyer_email,
            'buyer_phone' => $request->buyer_phone,
            'buyer_address' => $request->buyer_address,
        ]);

        return redirect('/discover')->with('success', 'Order placed successfully!');
    }

    public function index()
    {
        $orders = Order::where('seller_id', auth()->id())
            ->with(['product', 'buyer'])
            ->latest()
            ->get();
        return view('orders.index', compact('orders'));
    }
}