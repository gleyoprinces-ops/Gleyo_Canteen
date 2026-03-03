<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use Illuminate\Http\Request;

class SaleController extends Controller
{
    public function store(Request $request) 
    {
        $request->validate
        ([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::find($request->product_id);
        
        if ($product->current_stock < $request->quantity) 
            {
                return redirect()->back()->with('error', 'Not enough stock for ' . $product->product_name);
            }
            
        $product->decrement('current_stock', $request->quantity);
            
        Sale::create
        ([
            'product_id' => $request->product_id,
            'quantity' => $request->quantity,
            'total_price' => $product->price * $request->quantity
        ]);
            
        return redirect()->back()->with('success', 'Sale recorded! Stock decreased.');       
    }
        
    public function index()
    {
        $sales = \App\Models\Sale::with('product')
        ->whereDate('created_at', \Carbon\Carbon::today())
        ->orderBy('created_at', 'desc')
        ->get();
            
        return view('sales.index', compact('sales'));
    }
}