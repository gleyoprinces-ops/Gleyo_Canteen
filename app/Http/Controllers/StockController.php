<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate
        ([
            'product_id' => 'required|exists:products,id',
            'supplier_id' => 'required|exists:suppliers,id',
            'quantity' => 'required|integer|min:1', 
            'delivery_reference' => 'required|unique:stock_entries,delivery_reference', 
        ]);
        
        DB::transaction
        (function () use ($validated) {
            DB::table('stock_entries')->insert
            ([
                'product_id' => $validated['product_id'],
                'supplier_id' => $validated['supplier_id'],
                'quantity' => $validated['quantity'],
                'delivery_reference' => $validated['delivery_reference'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            
            $product = Product::find($validated['product_id']);
            $product->increment('current_stock', $validated['quantity']);
        });
        
        return redirect()->back()->with('success', 'Stock delivery recorded successfully!');
    }
    
    public function index()
    {
        $stockLogs = DB::table('stock_entries')
        ->join('products', 'stock_entries.product_id', '=', 'products.id')
        ->join('suppliers', 'stock_entries.supplier_id', '=', 'suppliers.id')
        ->select('stock_entries.*', 'products.product_name', 'suppliers.supplier_name')
        ->orderBy('created_at', 'desc')
        ->get();
        
        return view('stocks.history', compact('stockLogs'));
    }
}